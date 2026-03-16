<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;

class ManualNotification extends Model
{
    protected $fillable = [
        'title',
        'message',
        'redirect_url',
        'target_platform',
        'priority',
        'media',
        'repeat',
        'send_now',
        'trigger_at',
        'status',
        'is_active',
        'segment_slug',
    ];

    protected $casts = [
        'send_now' => 'boolean',
        'is_active' => 'boolean',
        'trigger_at' => 'datetime',
    ];

    public static function sendManualNotification($notification)
    {
        $segmentSlug = $notification->segment_slug;
        $userIds = [];
        if ($segmentSlug === 'free') {
            $userIds = DB::table('posts')
                ->where('featured', 0)
                ->distinct()
                ->join('users', 'posts.user_id', '=', 'users.id')
                ->pluck('users.id');

        } elseif ($segmentSlug === 'subscribed') {
            $userIds = DB::table('posts')
                ->where('featured', 1)
                ->distinct()
                ->join('users', 'posts.user_id', '=', 'users.id')
                ->pluck('users.id');

        } elseif ($segmentSlug === 'all') {
            $userIds = DB::table('users')->pluck('id');

        } else {
            $segment = Segment::where('slug', $segmentSlug)->first();
            if ($segment) {
                $userIds = $segment->users()->pluck('id');
            }
        }

        if (count($userIds)>0) {
            try {
                $instance = new static;
                $instance->sendMultiCastFirebaseNotificationBatch($userIds, $notification->title, $notification->message, [
                    'redirect_url' => $notification->redirect_url,
                    'notification_id' => $notification->id,
                ]);
                $notification->update(['status' => 'sent']);
                Log::info("Notification ID {$notification->id} sent.");
            } catch (\Exception $e) {
                Log::error("Notification send error: " . $e->getMessage());
            }

            $notification->update(['status' => 'sent']);
            Log::info("Notification ID {$notification->id} sent.");
        }
    }

    public function sendMultiCastFirebaseNotificationBatch($userIds, $title, $body, $data = [] , $image = null)
    {
        $data = array_merge([
            'screen'    => 'Home',
            'timestamp' => now()->timestamp,
        ], $data);

        if (empty($userIds)) {
            throw new \Exception('No valid user IDs provided');
        }

        $tokens = DB::table('device_tokens')
            ->whereIn('user_id', $userIds)
            ->pluck('device_token')
            ->unique()
            ->values()
            ->toArray();

        if (empty($tokens)) {
            throw new \Exception('No device tokens found for any user');
        }

        $bodyWithApp = $body . ' ' . config('app.name');
        $messaging = app(Messaging::class);
        $chunks = array_chunk($tokens, 500);
        $results = [];

        foreach ($chunks as $chunk) {
            $message = CloudMessage::new()
                ->withNotification([
                    'title' => $title,
                    'body'  => $bodyWithApp,
                    'image' => $image,
                ])
                ->withData($data);

            $report = $messaging->sendMulticast($message, $chunk);

            $results[] = [
                'success'       => $report->successes()->count(),
                'failure'       => $report->failures()->count(),
                'invalidTokens' => $report->invalidTokens(),
            ];
        }
        return $results;
    }
}
