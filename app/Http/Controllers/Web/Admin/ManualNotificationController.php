<?php


namespace App\Http\Controllers\Web\Admin;

use App\Models\ManualNotification;
use App\Models\Segment;
use Illuminate\Http\Request;

// Increase the server resources
$iniConfigFile = __DIR__ . '/../../../Helpers/Functions/ini.php';
if (file_exists($iniConfigFile)) {
    include_once $iniConfigFile;
}

class ManualNotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = ManualNotification::query();

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('repeat')) {
            $query->where('repeat', $request->repeat);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $notifications = $query->latest()->paginate(20);
        return view('admin.manual-notifications.index', compact('notifications'));
    }

    public function create()
    {
        $customSegments = Segment::latest()->get();
        return view('admin.manual-notifications.create', compact('customSegments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:60',
            'message' => 'required|max:150',
            'redirect_url' => 'required|url',
            'target_platform' => 'required|in:app,web,both',
            'priority' => 'nullable|in:1st,2nd,3rd',
            'media' => 'nullable|image|max:2048',
            'repeat' => 'nullable|in:none,daily,weekly,monthly',
            'send_now' => 'required|boolean',
            'trigger_at' => 'nullable|date',
            'segment_slug' => 'required|string|max:100',
        ]);

        if ($request->hasFile('media')) {
            $path = $request->file('media')->store('notifications', 'public');
            $data['media'] = asset('storage/' . $path);
        }

        $data['status'] = $data['send_now'] ? 'sent' : 'scheduled';
        $notification = ManualNotification::create($data);
        if ($data['send_now']) {
            ManualNotification::sendManualNotification($notification, $notification->media);
        }

        return redirect()->route('admin.manual-notifications.index')->with('success', 'Notification created');
    }

    public function edit(ManualNotification $manualNotification)
    {
        $customSegments = Segment::latest()->get();
        return view('admin.manual-notifications.edit', compact('manualNotification', 'customSegments'));
    }

    public function update(Request $request, ManualNotification $manualNotification)
    {
        $data = $request->validate([
            'title' => 'required|max:60',
            'message' => 'required|max:150',
            'redirect_url' => 'required|url',
            'target_platform' => 'required|in:app,web,both',
            'priority' => 'nullable|in:1st,2nd,3rd',
            'media' => 'nullable|image|max:2048',
            'repeat' => 'nullable|in:none,daily,weekly,monthly',
            'send_now' => 'required|boolean',
            'trigger_at' => 'nullable|date',
            'is_active' => 'boolean',
            'segment_slug' => 'required|string|max:100',
        ]);

        if ($request->hasFile('media')) {
            $data['media'] = $request->file('media')->store('notifications', 'public');
        }

        $manualNotification->update($data);

        return redirect()->route('admin.manual-notifications.index')->with('success', 'Notification updated');
    }

    public function destroy(ManualNotification $manualNotification)
    {
        $manualNotification->delete();
        return redirect()->back()->with('success', 'Notification deleted');
    }

    public function toggleStatus(ManualNotification $manualNotification)
    {
        $manualNotification->update(['is_active' => !$manualNotification->is_active]);
        return redirect()->back()->with('success', 'Status updated');
    }

    public function CustomSegment(Request $request)
    {
        $data = $request->validate([
            'segment' => 'sometimes|in:free,subscribed,custom',
            'custom_segment_name' => 'required|string|max:255',
            'custom_segment_users' => 'required|array',
            'custom_segment_users.*' => 'integer|exists:users,id',
        ]);

        $slug = \Str::slug($data['custom_segment_name']);

        if (Segment::where('slug', $slug)->exists()) {
            return response()->json([
                'message' => 'Segment name already exists. Choose a different name.'
            ], 422);
        }

        $segment = Segment::create([
            'name' => $data['custom_segment_name'],
            'slug' => $slug,
        ]);

        $segment->users()->sync($data['custom_segment_users']);

        return response()->json($segment);
    }

}
