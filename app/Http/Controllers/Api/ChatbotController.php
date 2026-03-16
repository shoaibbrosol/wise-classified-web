<?php

namespace App\Http\Controllers\Api;

use DB;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class ChatbotController extends BaseController
{

    public function index(Request $request)
    {
        $userId = $request->input('userId');
        $name = $request->input('name');
        $message = $request->input('title');

        $secret = env('CHATBASE_SECRET');
        $userHash = $userId ? hash_hmac('sha256', $userId, $secret) : null;

        $query = http_build_query(array_filter([
            'name' => $name ? $name : null,
            'title' => $message ? $message : null,
            'userId' => $userId ? $userId : null,
            'userHash' => $userId ? $userHash : null,
        ]));

        $url = url('/chat-index') . ($query ? '?' . $query : '');

        $response = [
            'status' => true,
            'url' => $url,
        ];

        if ($userId) {
            $response['userHash'] = $userHash;
        }

        return response()->json($response);
    }

}