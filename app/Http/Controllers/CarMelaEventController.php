<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Web\Front\FrontController;
use App\Mail\CarMelaEventEmail;
use App\Models\CarMelaEvent;
use App\Models\CarMelaEventPicture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\Mail;
use Larapen\LaravelMetaTags\Facades\MetaTag;
use Illuminate\Support\Facades\File;

class CarMelaEventController extends FrontController
{
    public function carMelaFrontView()
    {
        // Meta Tags
        [$title, $description, $keywords] = getMetaTag('auction-sheet');
        MetaTag::set('title', $title);
        MetaTag::set('description', strip_tags($description));
        MetaTag::set('keywords', $keywords);

        // Open Graph
        $this->og->title($title)->description($description)->type('website');
        view()->share('og', $this->og);
        return view('front.car-mela.index');
    }
    public function carMelaForm()
    {
        // Meta Tags
        [$title, $description, $keywords] = getMetaTag('auction-sheet');
        MetaTag::set('title', $title);
        MetaTag::set('description', strip_tags($description));
        MetaTag::set('keywords', $keywords);

        // Open Graph
        $this->og->title($title)->description($description)->type('website');
        view()->share('og', $this->og);
        return view('front.car-mela.form');
    }
    public function index(Request $request)
    {

        $query = CarMelaEvent::query();
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('contact_number', 'LIKE', "%{$search}%")
                    ->orWhere('ride_number', 'LIKE', "%{$search}%")
                    ->orWhere('chassis_number', 'LIKE', "%{$search}%");
            });
        }

        $enrolments = $query->with('carPicture')->orderBy('id', 'desc')->paginate(25);

        return view('admin.car-mela.index', compact('enrolments'));
    }
    public function store(Request $request)
    {

        $type = $request->input('type');
        $currentYear = (int) now()->year;

        $base  = [
            'type'   => ['required', Rule::in(['sell','display'])],
            'name'   => ['required','string','min:2','max:50'],
            'contact_number' => ['required','regex:/^(?:\+92|0092|92|0)3\d{9}$/'],
            'email'  => ['required','email'],
            // Pictures are required; if present must be 1–4 valid images
            'pictures'   => ['required','array','min:3','max:4'],
            'pictures.*' => ['file','image','mimes:jpg,jpeg,png,webp','max:7096'],
            'inspection_report'    => ['nullable','file','mimes:pdf','max:5096'],
            'auction_sheet_report' => ['nullable','file','mimes:pdf','max:5096'],
            'chassis_number'      => ['nullable','string','max:30'],
            'ride_number' => ['nullable','alpha_num','max:30'],
            'make'              => ['required','string'],
            'model'         => ['required','string'],
            'variant'              => ['required','string'],
        ];
        // SELL-specific rules
        $sell = [
            'year_of_manufacture' => ['nullable','integer','digits:4','min:1900','max:'.$currentYear],
            'engine_capacity' => ['nullable','integer','between:600,8000'],
            'transmission'    => ['nullable','string','max:50'],
            'mileage'      => ['nullable','integer','min:0'],
            'price' => ['required','integer','min:0'],
        ];

        // DISPLAY-specific rules
        $display = [
            'whats_cool'              => ['nullable','string','max:500'],
            'zero_to_hundred'         => ['nullable','numeric','between:0,100'],
            'horsepower'              => ['nullable','integer','between:0,2000'],
            'top_speed'               => ['nullable','integer','between:0,500'],
        ];

        $rules = $type === 'sell'
            ? array_merge($base, $sell)
            : array_merge($base, $display);

        $messages = [
            'contact_number.regex' => 'Use a valid Pakistan mobile number (e.g., 03XXXXXXXXX or +923XXXXXXXXX).',
            'pictures.*.max' => 'Each image must be 4MB or smaller.',
            'inspection_report.max' => 'Each file must be 5MB or smaller.',
            'auction_sheet_report.max' => 'Each file must be 5MB or smaller.',
        ];

        $validated = $request->validate($rules, $messages);

        try {

        // Optional uploads
        $inspectionPath = $request->file('inspection_report')
            ? $this->storeRawFile($request->file('inspection_report'), 'car-mela/reports/')
            : null;

        $auctionPath = $request->file('auction_sheet_report')
            ? $this->storeRawFile($request->file('auction_sheet_report'), 'car-mela/reports/')
            : null;
          //  dd($validated);
          //$userId =  @auth()->user()->id;
          $email = $validated['email'] ?? null;
        $enrolment = CarMelaEvent::create([
            //'user_id' => $userId,
            'type' => $validated['type'],
            'name' => $validated['name'],
            'contact_number' => $validated['contact_number'],
            'email' => $email,
            'make' => $validated['make'] ?? null,
            'model' => $validated['model'] ?? null,
            'variant' => $validated['variant'] ?? null,
            'engine_capacity' => $validated['engine_capacity']?? null,
            'chassis_number' => $validated['chassis_number'] ?? null,
            'mileage' => $validated['mileage'] ?? null,
            'price' => $validated['price'] ?? null,
            'ride_number' => $validated['ride_number'] ?? null,
            'transmission' => $validated['transmission'] ?? null,
            'year_of_manufacture' => $validated['year_of_manufacture'] ?? null,
            'whats_cool' => $validated['whats_cool'] ?? null,
            'zero_to_hundred' => $validated['zero_to_hundred'] ?? null,
            'horsepower' => $validated['horsepower'] ?? null,
            'top_speed' => $validated['top_speed'] ?? null,

            'inspection_report_path' => $inspectionPath,
            'auction_sheet_report_path' => $auctionPath,
        ]);

        foreach ($request->file('pictures', []) as $file) {
            $this->optimizeAndStoreImage($file, 'car-mela/pictures',$enrolment->id);
        }
        if ($email){
            try {
                Mail::to($email)->send(new CarMelaEventEmail('','Enrolment for Car Mela Event'));
            }catch (\Exception $e){
                activity('car mela email error')
                    ->withProperties([
                        'message' => $e->getMessage()
                    ])
                    ->log("car mela email error");
                return false;
            }
        }


        }catch (\Exception $e){

            activity('car mela error')
                ->withProperties([
                    'message' => $e->getMessage()
                ])
                ->log("car mela error");
            return response()->json(['success' => false,'message' => $e->getMessage()],500);
        }
        $payload = ['message' => 'Enrolment submitted successfully.'];
        //if ($request->is('api/*')){
            return response()->json(['success' => true,'message' => 'Enrolment submitted successfully.'],201);
       // }
        //return  redirect()->route('car_mela_event')->with('success', $payload['message']);
    }

    protected function storeRawFile( $uploadedFile, $dir)
    {
        try {
            $dir = trim($dir, '/');                 // e.g. "car-mela/reports"
            $abs = public_path($dir);

            if (!File::isDirectory($abs)) {
                File::makeDirectory($abs, 0775, true);
            }

            $ext  = strtolower($uploadedFile->getClientOriginalExtension() ?: 'bin');
            $name = Str::uuid()->toString().'.'.$ext;      // or: bin2hex(random_bytes(16)).'.'.$ext

            // move() also removes the temp file
            $uploadedFile->move($abs, $name);

            // Return relative path; use asset($path) for URL
            return $dir.'/'.$name;
        } catch (\Exception $e) {
            activity('car mela files error')->withProperties(['message' => $e->getMessage()])->log('car mela files error');
            return null;
        }
    }

    protected function optimizeAndStoreImage($uploadedFile, $dir,$id)
    {
        try {

            $fileName1 = $uploadedFile->getClientOriginalName();
           $res= $uploadedFile->move(storage_path('app/public/tmp/car-mela'), $fileName1);
            $absPath = $res->getPathname();

        $image = Image::read($absPath);
            $ext = strtolower(pathinfo($absPath, PATHINFO_EXTENSION) ?: 'jpg');
        //$ext = $uploadedFile->extension();
        $fileName = Str::uuid().'.'.$ext;

        $width = $image->width();
        $height = $image->height();

        // Prepare resized images
        $small = clone $image;
        $large = clone $image;

        if ($width > $height) {
            $small->resize(350, 350, function ($constraint) {
                $constraint->aspectRatio();
            });
            $large->resize(800, 600, function ($constraint) {
                $constraint->aspectRatio();
            });
        } else {
            $small->resize(350, 350, function ($constraint) {
                $constraint->aspectRatio();
            });
            $large->resize(800, 600, function ($constraint) {
                $constraint->aspectRatio();
            });
        }
            $publicSmallDir = public_path($dir . DIRECTORY_SEPARATOR . 'small');
            $publicLargeDir = public_path($dir . DIRECTORY_SEPARATOR . 'large');
            File::ensureDirectoryExists($publicSmallDir, 0755, true);
            File::ensureDirectoryExists($publicLargeDir, 0755, true);

            $publicSmallPath = $publicSmallDir . DIRECTORY_SEPARATOR . $fileName;
            $publicLargePath = $publicLargeDir . DIRECTORY_SEPARATOR . $fileName;

            File::put($publicSmallPath, (string) $small->encode());
            File::put($publicLargePath, (string) $large->encode());

        // Paths for resized images
        $smallPath = "{$dir}/small/{$fileName}";
        $largePath = "{$dir}/large/{$fileName}";
//        Storage::disk('public')->put($smallPath, (string)$small->encode());
//        Storage::disk('public')->put($largePath, (string)$large->encode());

        CarMelaEventPicture::create([
            'name' => $fileName,
            'car_mela_event_id' => $id,
            'small_path' => $smallPath,
            'larg_path' => $largePath,
        ]);

            return true;
        }catch (\Exception $e){
            activity('car mela pic error')
                ->withProperties([
                    'message' => $e->getMessage()
                ])
                ->log("car mela pic error");
        }finally {
            if (function_exists('gc_collect_cycles')) { gc_collect_cycles(); }

            // Always delete temp
            if ($absPath && File::exists($absPath)) {
                File::delete($absPath);
            }
        }
        return true;
    }
    public function carMelaSuccess()
    {
        // Meta Tags
        [$title, $description, $keywords] = getMetaTag('auction-sheet');
        MetaTag::set('title', $title);
        MetaTag::set('description', strip_tags($description));
        MetaTag::set('keywords', $keywords);

        // Open Graph
        $this->og->title($title)->description($description)->type('website');
        view()->share('og', $this->og);
        return view('front.car-mela.success');
    }
}
