<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityController extends Controller
{
    public function getAll()
    {
        $activities = Activity::orderBy('id', 'desc')->paginate(10);
        return view('admin.activity-log', compact('activities'));
    }
}
