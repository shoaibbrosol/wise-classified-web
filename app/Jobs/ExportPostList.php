<?php

namespace App\Jobs;

use App\Mail\AdsExportMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class ExportPostList implements ShouldQueue
{
    use Queueable;
    protected $format;
    protected $email;
    /**
     * Create a new job instance.
     */
    public function __construct($format, $email)
    {
        $this->format = $format;
        $this->email = $email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(0);

        $allAds = [];

        DB::table('posts')
            ->select(
                'posts.id',
                'posts.title',
                'posts.phone',
                'posts.price',
                'posts.email',
                'posts.contact_name',
                'posts.description',
                'posts.mileage',
                'posts.tags',
                'posts.engine_capacity',
                'posts.created_at',
                'posts.featured',
                'pictures.file_path',
                'pictures.position',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(categories.name, '$.en')) as category_name"),
                DB::raw("MAX(CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'PROVINCE' THEN JSON_UNQUOTE(JSON_EXTRACT(fields_options.value, '$.en')) END) as province"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(cities.name, '$.en')) as city_name"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(areas.name, '$.en')) as area_name"),
                DB::raw("MAX(CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'MAKE' THEN JSON_UNQUOTE(JSON_EXTRACT(fields_options.value, '$.en')) END) as make"),
                DB::raw("MAX(CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'ASSEMBLY' THEN JSON_UNQUOTE(JSON_EXTRACT(fields_options.value, '$.en')) END) as assembly"),
                DB::raw("MAX(CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'COLOR' THEN SUBSTRING_INDEX(JSON_UNQUOTE(JSON_EXTRACT(fields_options.value, '$.en')), ',', 1) END) as color"),
                DB::raw("GROUP_CONCAT(DISTINCT CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'Features' THEN JSON_UNQUOTE(JSON_EXTRACT(fields_options.value, '$.en')) END SEPARATOR ', ') as features"),
                DB::raw("MAX(CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'YEAR' THEN post_values.value END) as year"),
                DB::raw("MAX(CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'SEATING CAPACITY' THEN JSON_UNQUOTE(JSON_EXTRACT(fields_options.value, '$.en')) END) as seating_capacity"),
                DB::raw("MAX(CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'TRANSMISSION' THEN JSON_UNQUOTE(JSON_EXTRACT(fields_options.value, '$.en')) END) as transmision"),
                DB::raw("MAX(CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'ENGINE TYPE' THEN JSON_UNQUOTE(JSON_EXTRACT(fields_options.value, '$.en')) END) as engine_type"),
                DB::raw("MAX(CASE WHEN JSON_UNQUOTE(JSON_EXTRACT(fields.name, '$.en')) = 'Model' THEN post_values.value END) as model")
            )
            ->leftJoin('categories', 'posts.category_id', '=', 'categories.id')
            ->leftJoin('cities', 'posts.city_id', '=', 'cities.id')
            ->leftJoin('areas', 'posts.area_id', '=', 'areas.id')
            ->leftJoin('post_values', 'posts.id', '=', 'post_values.post_id')
            ->leftJoin('fields', 'post_values.field_id', '=', 'fields.id')
            ->leftJoin('fields_options', 'post_values.value', '=', 'fields_options.id')
            ->leftJoin('pictures', function ($join) {
                $join->on('posts.id', '=', 'pictures.post_id')
                    ->where('pictures.position', '=', 0);
            })
            ->groupBy('posts.id')
            ->orderBy('posts.id')
            ->chunkById(1000, function ($adsChunk) use (&$allAds) {
                foreach ($adsChunk as $ad) {
                    $allAds[] = (object) $ad;
                }
            });

        if($this->format== 'pdf'){
            // Now pass to PDF
            $pdf = Pdf::loadView('admin.exports.ads-pdf', ['ads' => $allAds])->setPaper('a4', 'portrait');

            $filePath = 'uploads/exports/ads_export_' . now()->timestamp . '.pdf';
            Storage::disk('public')->put($filePath, $pdf->output());
            $fullPath = storage_path('app/public/' . $filePath);
        }elseif($this->format=='json'){
            $formattedAds = [];

            foreach ($allAds as $key=> $ad) {
                $rawSlug = slugify(stripNonAsciiAndExtendedChars($ad->title));
                $bannedSlugs = regexSimilarRoutesPrefixes();
                foreach ($bannedSlugs as $bannedSlug) {
                    if (str_starts_with($rawSlug, $bannedSlug)) {
                        $rawSlug = '~' . $rawSlug;
                        break;
                    }
                }

                $formattedAds[] = [
                    "Ad Listing" => sprintf('%02d', $key + 1),
                    "Title" => $ad->title ?? 'Not Found / Not Available',
                    "Category / Body Type" => $ad->category_name ?? 'Not Found / Not Available',
                    "Make / Brand" => $ad->make ?? 'Not Found / Not Available',
                    "Model" => $ad->model ?? 'Not Found / Not Available',
                    "Variant" => $ad->title ?? 'Not Found / Not Available',
                    "Year" => $ad->year ?? 'Not Found / Not Available',
                    "Engine Capacity" => $ad->engine_capacity ?? 'Not Found / Not Available',
                    "Ad Listing URL" => url($rawSlug . '/' . $ad->id.':'.$ad->title ?? ''),
                    "Image" => $ad->file_path ? asset('storage/' . $ad->file_path) : 'Not Found / Not Available',
                    "Location" => [
                        "Province" => !empty($ad->province) ? $ad->province : 'Not Found / Not Available',
                        "City" => !empty($ad->city_name) ? $ad->city_name : 'Not Found / Not Available',
                        "Area" => !empty($ad->area_name) ? $ad->area_name : 'Not Found / Not Available',
                    ],
                    "Price" => $ad->price ? number_format($ad->price) . ' PKR' : 'Not Found / Not Available',

                    "Highlights" => [
                        "Year" => !empty($ad->year) ? $ad->year : 'Not Found / Not Available',
                        "Mileage" => !empty($ad->mileage) ? $ad->mileage : 'Not Found / Not Available',
                        "Engine/Fuel Type" => !empty($ad->engine_type) ? $ad->engine_type : 'Not Found / Not Available',
                        "Transmission Type" => !empty($ad->transmision) ? $ad->transmision : 'Not Found / Not Available',
                    ],
                    "Body Color" => $ad->color ?? 'Not Found / Not Available',
                    "Seating Capacity" => $ad->seating_capacity ?? 'Not Found / Not Available',
                    "Features" => !empty($ad->features) ? array_map('trim', explode(',', $ad->features)) : ['Not Found / Not Available'],
                    "Posted By / Seller / Dealer" => $ad->contact_name ?? 'Not Found / Not Available',
                    "Seller Contact Number" => $ad->phone ?? 'Not Found / Not Available',
                    "Seller Contact Email" => $ad->email ?? 'Not Found / Not Available',
                    "Seller Location" => implode(', ', array_filter([$ad->province, $ad->city_name, $ad->area_name])),
                    "Posted On" => \Carbon\Carbon::parse($ad->created_at)->format('jS F, Y'),
                    "Description" => strip_tags($ad->description ?? 'Not Found / Not Available'),
                    "Tags" => $ad->tags ?? 'Not Found / Not Available',
                    "Featured" => $ad->featured == 1 ? 'Yes' : 'No',
                ];

            }

            $jsonFormatted = json_encode($formattedAds, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            $filePath = 'uploads/exports/ads_export_' . now()->timestamp . '.json';
            Storage::disk('public')->put($filePath, $jsonFormatted);
            $fullPath = storage_path('app/public/' . $filePath);
        }elseif ($this->format == 'txt') {
            $textFormatted = "";

            foreach ($allAds as $key => $ad) {
                $rawSlug = slugify(stripNonAsciiAndExtendedChars($ad->title));
                $bannedSlugs = regexSimilarRoutesPrefixes();
                foreach ($bannedSlugs as $bannedSlug) {
                    if (str_starts_with($rawSlug, $bannedSlug)) {
                        $rawSlug = '~' . $rawSlug;
                        break;
                    }
                }

                $features = !empty($ad->features) ? array_map('trim', explode(',', $ad->features)) : ['Not Found / Not Available'];

                $textFormatted .= "Ad Listing:" . sprintf('%02d', $key + 1) . " \n";
                $textFormatted .= "Title: " . ($ad->title ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Category / Body Type: " . ($ad->category_name ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Make / Brand: " . ($ad->make ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Model: " . ($ad->model ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Variant: " . ($ad->title ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Year: " . ($ad->year ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Engine Capacity: " . ($ad->engine_capacity ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Ad Listing URL: " . url($rawSlug . '/' . $ad->id) . "\n";
                $textFormatted .= "Image URL: " . ($ad->file_path ? asset('storage/' . $ad->file_path) : 'Not Found / Not Available') . "\n";
                $textFormatted .= "\nLocation:\n";
                $textFormatted .= " - Province: " . ($ad->province ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= " - City: " . ($ad->city_name ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= " - Area: " . ($ad->area_name ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Price: " . ($ad->price ? number_format($ad->price) . ' PKR' : 'Not Found / Not Available') . "\n";

                $textFormatted .= "\nHighlights:\n";
                $textFormatted .= " - Year: " . ($ad->year ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= " - Mileage: " . ($ad->mileage ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= " - Engine/Fuel Type: " . ($ad->engine_type ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= " - Transmission Type: " . ($ad->transmision ?? 'Not Found / Not Available') . "\n";

                $textFormatted .= "Body Color: " . ($ad->color ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Seating Capacity: " . ($ad->seating_capacity ?? 'Not Found / Not Available') . "\n";

                $textFormatted .= "\nFeatures:\n";
                foreach ($features as $feature) {
                    $textFormatted .= " - " . $feature . "\n";
                }

                $textFormatted .= "\nPosted By / Seller / Dealer: " . ($ad->contact_name ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Seller Contact Number: " . ($ad->phone ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Seller Contact Email: " . ($ad->email ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Seller Location: " . implode(', ', array_filter([$ad->province, $ad->city_name, $ad->area_name])) . "\n";
                $textFormatted .= "Posted On: " . \Carbon\Carbon::parse($ad->created_at)->format('jS F, Y') . "\n";
                $textFormatted .= "Description: " . strip_tags($ad->description ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Tags: " . ($ad->tags ?? 'Not Found / Not Available') . "\n";
                $textFormatted .= "Featured: " . ($ad->featured == 1 ? 'Yes' : 'No') . "\n\n";
                $textFormatted .= "========================================\n";
            }

            $filePath = 'uploads/exports/ads_export_' . now()->timestamp . '.txt';
            Storage::disk('public')->put($filePath, $textFormatted);
            $fullPath = storage_path('app/public/' . $filePath);
        }elseif ($this->format == 'doc')
        {
            $phpWord = new PhpWord();

// Ensure temp folder exists
            $tempPath = storage_path('app/temp');
            if (!file_exists($tempPath)) {
                mkdir($tempPath, 0755, true);
            }

// Set custom temp directory
            \PhpOffice\PhpWord\Settings::setTempDir($tempPath);
            $section = $phpWord->addSection();

            foreach ($allAds as $key => $ad) {
                $rawSlug = slugify(stripNonAsciiAndExtendedChars($ad->title));
                $bannedSlugs = regexSimilarRoutesPrefixes();
                foreach ($bannedSlugs as $bannedSlug) {
                    if (str_starts_with($rawSlug, $bannedSlug)) {
                        $rawSlug = '~' . $rawSlug;
                        break;
                    }
                }

                $features = !empty($ad->features) ? array_map('trim', explode(',', $ad->features)) : ['Not Found / Not Available'];

                $section->addText("Ad Listing #" . sprintf('%02d', $key + 1), ['bold' => true]);

                $section->addText("Title: " . $this->safeText($ad->title));
                $section->addText("Category / Body Type: " . $this->safeText($ad->category_name));
                $section->addText("Make / Brand: " . $this->safeText($ad->make));
                $section->addText("Model: " . $this->safeText($ad->model));
                $section->addText("Variant: " . $this->safeText($ad->title));
                $section->addText("Year: " . $this->safeText($ad->year));
                $section->addText("Engine Capacity: " . $this->safeText($ad->engine_capacity));
                $section->addText("Ad Listing URL: " . $this->safeText(url($rawSlug . '/' . $ad->id)));
                $section->addText("Image: " . $this->safeText($ad->file_path ? asset('storage/' . $ad->file_path) : 'Not Found / Not Available'));

                $section->addText("Location:");
                $section->addText(" Province: " . $this->safeText($ad->province));
                $section->addText(" City: " . $this->safeText($ad->city_name));
                $section->addText(" Area: " . $this->safeText($ad->area_name));

                $section->addText("Price: " . ($ad->price ? number_format($ad->price) . ' PKR' : 'Not Found / Not Available'));

                $section->addText("Highlights:");
                $section->addText(" Year: " . $this->safeText($ad->year));
                $section->addText(" Mileage: " . $this->safeText($ad->mileage));
                $section->addText(" Engine/Fuel Type: " . $this->safeText($ad->engine_type));
                $section->addText(" Transmission Type: " . $this->safeText($ad->transmision));

                $section->addText("Body Color: " . $this->safeText($ad->color));
                $section->addText("Seating Capacity: " . $this->safeText($ad->seating_capacity));

                $section->addText("Features:");
                foreach ($features as $feature) {
                    $section->addText( $this->safeText($feature));
                }

                $section->addText("Posted By / Seller / Dealer: " . $this->safeText($ad->contact_name));
                $section->addText("Seller Contact Number: " . $this->safeText($ad->phone));
                $section->addText("Seller Contact Email: " . $this->safeText($ad->email));
                $section->addText("Seller Location: " . $this->safeText(implode(', ', array_filter([$ad->province, $ad->city_name, $ad->area_name]))));
                $section->addText("Posted On: " . $this->safeText(\Carbon\Carbon::parse($ad->created_at)->format('jS F, Y')));

                // Break long description lines to avoid large unwrapped text
                $description = wordwrap(strip_tags($ad->description ?? 'Not Found / Not Available'), 100, "\n", true);
                $section->addText("Description: " . $this->safeText($description));

                $section->addText("Tags: " . $this->safeText($ad->tags));
                $section->addText("Featured: " . ($ad->featured == 1 ? 'Yes' : 'No'));
                $section->addText(""); // Add line break
                $section->addText("====================================");
            }


            $fileName = 'ads_export_' . now()->timestamp . '.docx';
            $filePath = storage_path('app/public/uploads/exports/' . $fileName);

// Create directory if not exists
            if (!file_exists(dirname($filePath))) {
                mkdir(dirname($filePath), 0755, true);
            }

// Write to file using PhpWord directly
            $writer = IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save($filePath);
            $fullPath =$filePath;
        }


        Mail::to( $this->email)->send(new AdsExportMail($fullPath));
    }
    function safeText($text) {
        return htmlspecialchars($text ?? 'Not Found / Not Available', ENT_QUOTES, 'UTF-8');
    }

}
