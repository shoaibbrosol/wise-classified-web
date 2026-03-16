<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\FirebaseNotificationService;
use App\Models\DeviceToken;
use App\Models\Payment;
class SendSubscriptionExpirationNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription:notify-expiration';
    protected $description = 'Send subscription expiration notification';
    protected $firebase;

    /**
     * The console command description.
     *
     * @var string
     */

    /**
     * Execute the console command.
     */

    public function __construct(FirebaseNotificationService $firebaseService)
    {
        parent::__construct();
        $this->firebaseService = $firebaseService;
    }
    public function handle()
    {
        $payments = Payment::where('period_end', '<=', Carbon::now()->addDays(1))
            ->where('period_end', '>', Carbon::now())
            ->where('payable_type', 'App\\Models\\User')
            ->where('payable_id', '!=', null)
            ->get();

        foreach ($payments as $payment) {
            $userDeviceTokens = DeviceToken::where('user_id', $payment->user_id)->pluck('device_token');

            // Send notification to the user
            $this->firebaseService->sendToDevice(
                $userDeviceTokens->device_token, // You might have a relationship for device tokens for users
                'Subscription Expiration',
                'Your subscription is about to expire in 1 day.',
                ['subscription_end' => $payment->period_end]
            );
        }

    }
}
