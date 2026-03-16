<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TempImageController extends Controller
{

    public function uploadBase64(Request $request)
    {
        $request->validate([
            'image_base64' => 'required|string',
        ]);

        $imageData = $request->input('image_base64');

        if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
            $imageData = substr($imageData, strpos($imageData, ',') + 1);
            $extension = strtolower($type[1]);

            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                return response()->json(['error' => 'Unsupported image type'], 422, [], JSON_INVALID_UTF8_IGNORE);
            }

            $decodedImage = base64_decode($imageData, true);
            if ($decodedImage === false) {
                return response()->json(['error' => 'Base64 decode failed'], 422, [], JSON_INVALID_UTF8_IGNORE);
            }

            $filename = '/temp_images/' . Str::uuid() . '.' . $extension;

            try {
                $res = Storage::disk('s3')->put($filename, $decodedImage);
            } catch (\Exception $e) {
                return response()->json(['error' => 'S3 upload failed: ' . $e->getMessage()], 500, [], JSON_INVALID_UTF8_IGNORE);
            }

            $url = Storage::disk('s3')->url($filename);

            return response()->json([
                'message' => 'Image uploaded successfully',
                'path' => $filename,
                'url' => $url
            ], 200, [], JSON_INVALID_UTF8_IGNORE);
        }

        return response()->json(['error' => 'Invalid base64 image format'], 422, [], JSON_INVALID_UTF8_IGNORE);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'path' => 'required|string'
        ]);

        if (Storage::disk('s3')->exists($request->path)) {
            Storage::disk('s3')->delete($request->path);
            return response()->json(['message' => 'Image deleted successfully']);
        }

        return response()->json(['error' => 'File not found'], 404);
    }
}