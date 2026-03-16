<?php

namespace App\Http\Controllers;

use Http;
use App\Helpers\Aws;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\Storage;

class InspectionReportController extends Controller
{
    public function show($id)
    {
        //        $s3Url = 'https://s3.ap-southeast-2.amazonaws.com/test-media.wisemark3t.com/car_inspection_media/image_67fe04bb5f6da1744700603.png';
        //        $image = Aws::getBase64Image($s3Url);
        //        dd($image);
        //
        //        $parsedUrl = parse_url($s3Url, PHP_URL_PATH);
        //        $key = ltrim(substr($parsedUrl, strpos(ltrim($parsedUrl, '/'), '/') + 1),'/');
        //
        //        $url = Storage::disk('s3')->temporaryUrl($key, now()->addMinutes(10));
        //
        //        $imageData = base64_encode(file_get_contents($url));
        //        dd($imageData);
        //
        //        // 3. Use HTTP client to download it
        //        $response = Http::withOptions(['verify' => false])->get($url); // disable SSL verify for local
        //
        //        if ($response->successful()) {
        //            $filename = Str::random(10) . '.' . pathinfo($s3Url, PATHINFO_EXTENSION);
        //            $tempPath = storage_path('app/temp/' . $filename);
        //
        //            if (!file_exists(storage_path('app/temp'))) {
        //                mkdir(storage_path('app/temp'), 0777, true);
        //            }
        //            file_put_contents($tempPath, $response->body());
        //        } else {
        //            // Log error or handle fail
        //            dd($response->body());
        //        }
        //
        //
        ////       dd($url);
        //        $mainImage = base64_encode(file_get_contents($url));
        ////        dd($mainImage);

        $url = config('app.wisemarket_url');
        $apiUrl = $url . "/api/dashboard/v3/car-inspection/{$id}/detail";
        try {
            $response = Http::get($apiUrl);
            if ($response->successful()) {
                $data = $response->json();
                //dd($data['data']);
                return view('front.inspection-report.index', ['data' => $data['data']]);
            } else {
                return view('front.errors.404');
            }
        } catch (\Exception $e) {
            return abort(500, 'Failed to fetch inspection data');
        }
    }


    public function download($id)
    {
        $url = config('app.wisemarket_url');
        $apiUrl = $url . "/api/dashboard/v3/car-inspection/{$id}/detail";

        try {
            $response = Http::get($apiUrl);

            if ($response->successful()) {
                $data = $response->json()['data'];

                // 🔽 Use $isPdf flag to conditionally hide heavy sections in Blade
                $isPdf = true;
                $html = view('front.inspection-report.index2', compact('data', 'isPdf'))->render();

                // 🔽 Optional: crude HTML minification
                $html = preg_replace('/\s+/', ' ', $html);

                // 🔽 Define file save path
                $folderPath = public_path("pdfs/{$id}");
                $filePath = "{$folderPath}/inspection-report.pdf";

                if (!file_exists($folderPath)) {
                    mkdir($folderPath, 0755, true);
                }

                // 🔽 Generate optimized PDF using Browsershot
                Browsershot::html($html)
                    ->setNodeBinary(env('NODE_BINARY_PATH'))
                    ->setNpmBinary(env('NPM_BINARY_PATH'))
                    ->setChromePath(env('CHROME_BINARY_PATH'))
                    ->setEnvironmentOptions([
                        "XDG_CONFIG_HOME" => "/tmp/google-chrome-for-testing",
                        "XDG_CACHE_HOME" => "/tmp/google-chrome-for-testing"
                    ])
                    ->noSandbox()
                    ->waitUntilNetworkIdle()
                    ->timeout(180)
                    ->format('A4')
                    ->margins(5, 0, 5, 0)
                    ->scale(0.7) // 🔽 compress DPI to reduce size
                    ->save($filePath);

                // 🔽 Return download response
                return response()->download($filePath)->deleteFileAfterSend(false);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong (API Failed)',
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

//    public function download($id)
//    {
//        $folderPath = public_path("pdfs/{$id}");
//        $filePath = "{$folderPath}/inspection-report.pdf";
//
//        // Return cached file if already exists
//        if (file_exists($filePath)) {
//            return response()->download($filePath)->deleteFileAfterSend(false);
//        }
//
//        try {
//            ini_set('max_execution_time', 300);
//            $start = microtime(true);
//
//            // Cached API data (5 min)
//            $data = Cache::remember("inspection_{$id}", 300, function () use ($id) {
//                $url = config('app.wisemarket_url');
//                $apiUrl = $url . "/api/dashboard/v3/car-inspection/{$id}/detail";
//
//                $response = Http::get($apiUrl);
//                if ($response->successful()) {
//                    return $response->json()['data'];
//                }
//                throw new \Exception("API call failed for ID: $id");
//            });
//
//
//            // Render HTML
//            $html = view('front.inspection-report.index', compact('data'))->render();
//            // Ensure PDF folder exists
//            if (!file_exists($folderPath)) {
//                mkdir($folderPath, 0755, true);
//            }
//
//            // PDF Generation
//            Browsershot::html($html)
//                ->setNodeBinary(env('NODE_BINARY_PATH'))
//                ->setNpmBinary(env('NPM_BINARY_PATH'))
//                ->setChromePath(env('CHROME_BINARY_PATH'))
//                ->setEnvironmentOptions([
//                    "XDG_CONFIG_HOME" => "/tmp/google-chrome-for-testing",
//                    "XDG_CACHE_HOME" => "/tmp/google-chrome-for-testing"
//                ])
//                ->noSandbox()
//                ->waitForFunction('window.renderReady === true') // you must set this flag in JS when rendering completes
//                ->timeout(60) // Reduced timeout
//                ->format('A4')
//                ->margins(5, 0, 5, 0)
//                ->setOption('args', [
//                    '--disable-dev-shm-usage',
//                    '--disable-gpu',
//                    '--no-sandbox',
//                    '--disable-extensions',
//                    '--disable-setuid-sandbox',
//                ])
//                ->save($filePath);
//
//
//            return response()->download($filePath)->deleteFileAfterSend(false);
//
//        } catch (\Exception $e) {
//            \Log::error("PDF download error for ID {$id}: " . $e->getMessage());
//
//            return response()->json([
//                'success' => false,
//                'message' => 'Something went wrong',
//                'error' => $e->getMessage()
//            ], 500);
//        }
//    }



    public function checkStatus($id)
    {
        $url = config('app.wisemarket_url');
        $apiUrl = $url . "/api/dashboard/v3/car-inspection/{$id}/details";
        try {
            $response = Http::get($apiUrl);
            if ($response->successful()) {
                $data = $response->json();

                return response()->json([
                    'success' => true,
                    'message' => 'Status retrieved successfully',
                    'status' => $data['data']['status'],
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong',
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
            ], 500);
        }
    }
}
