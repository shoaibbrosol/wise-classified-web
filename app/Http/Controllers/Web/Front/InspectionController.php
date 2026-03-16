<?php

namespace App\Http\Controllers\Web\Front;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Larapen\LaravelMetaTags\Facades\MetaTag;
use Illuminate\Support\Facades\Hash;

class InspectionController extends FrontController
{
    public function index()
    {
        // Meta Tags
        [$title, $description, $keywords] = getMetaTag('auction-sheet');
        MetaTag::set('title', $title);
        MetaTag::set('description', strip_tags($description));
        MetaTag::set('keywords', $keywords);

        // Open Graph
        $this->og->title($title)->description($description)->type('website');
        view()->share('og', $this->og);
        return view('front.inspection-report.inspection_detail');
    }
    public function updateUserPassword(Request $request)
    {
        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'confirmed', // matches password_confirmation
            ],
        ]);

        $user = User::where('id',$request['user_id'])->first();
        $user->password = Hash::make($validated['password']);
        $user->save();

        return response()->json([
            'message' => 'Password updated successfully.'
        ]);
    }
}
