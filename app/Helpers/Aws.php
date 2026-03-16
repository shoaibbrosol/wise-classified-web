<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Aws
{
    public static function getBase64Image($s3Url)
    {
        $parsedUrl = parse_url($s3Url, PHP_URL_PATH);
        $key = ltrim(substr($parsedUrl, strpos(ltrim($parsedUrl, '/'), '/') + 1),'/');
        $url = Storage::disk('s3')->temporaryUrl($key, now()->addMinutes(10));

        $response = Http::withOptions(['verify' => false])->get($url); // disable SSL verify for local

        if ($response->successful()) {
            return 'data:image/jpeg;base64,'.base64_encode($response->body());
        } else {
            // Log error or handle fail
            return '';
        }


        //$imageData = base64_encode(file_get_contents($url));
        //return 'data:image/jpeg;base64,' . $imageData;
    }
}