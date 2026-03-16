<?php

namespace App\Observers;

use App\Helpers\Files\Storage\StorageDisk;
use App\Models\ThreadMessage;
use App\Models\ThreadParticipant;
use App\Models\DeviceToken;
use App\Services\FirebaseNotificationService;

class ThreadMessageObserver
{

    public function created(ThreadMessage $message)
    {
//        $data['sender_name'] = @$message->user->name;
//        $data['thread_id'] = $message->thread_id;
//        $data['screen'] = 'Home';
//        $data['test'] = true;
//        $data['timestamp'] = now()->timestamp;
//        $senderId = $message->user->id;
//
//        $participants = ThreadParticipant::where('thread_id', $message->thread_id)->pluck('user_id')->toArray();
//
//        $receiverId = collect($participants)->reject(fn($id) => $id == $senderId)->first();
//
//        $userDeviceTokens = DeviceToken::where('user_id', $receiverId)->pluck('device_token');
//
//        foreach ($userDeviceTokens as $token) {
//            app(FirebaseNotificationService::class)->sendToDevice(
//                $token,
//                "New Message Received From '{$data['sender_name']}'",
//                "$message->body",
//                $data
//            );
//        }

    }

	/**
	 * Listen to the Entry deleting event.
	 *
	 * @param ThreadMessage $message
	 * @return void
	 */
	public function deleting(ThreadMessage $message)
	{
		// Storage Disk Init.
		$disk = StorageDisk::getDisk();
		
		// Delete the message's file
		if (!empty($message->file_path)) {
			if ($disk->exists($message->file_path)) {
				$disk->delete($message->file_path);
			}
		}
	}
}
