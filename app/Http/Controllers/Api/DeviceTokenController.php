<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\DeviceToken;

class DeviceTokenController extends BaseController
{
    public function store(Request $request)
    {

        try {
            $request->validate([
                'device_token' => 'required|string|unique:device_tokens,device_token',
                'device_type' => 'nullable|string',
            ]);

            $user = auth('sanctum')->user();;

            $deviceToken = DeviceToken::create([
                'user_id' => $user->id,
                'device_token' => $request->device_token,
                'device_type' => $request->device_type,
                'app_version' => $request->app_version ?? null,
                'device_name' => $request->device_name ?? null,
            ]);

            return apiResponse()->json([
                'success' => true,
                'message' => 'Device token saved successfully.',
                'result' => $deviceToken
            ]);

        }catch (\Illuminate\Validation\ValidationException $e) {
            return apiResponse()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'result' => $e->errors(),
            ], 422);
        }catch (\Exception $e) {

            return apiResponse()->json([
                'success' => false,
                'message' => 'An unexpected error occurred while storing the device token.',
            ], 500);
        }



    }
}
