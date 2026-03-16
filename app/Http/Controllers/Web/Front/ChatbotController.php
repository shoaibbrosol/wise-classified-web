<?php

namespace App\Http\Controllers\Web\Front;

use DB;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class ChatbotController extends FrontController
{

        public function index(Request $request)
        {
            $name = $request->input('name');
            $message = $request->input('title');

            return view('front.chatbot.index', compact('name','message'));
        }

}