<?php

namespace App\Observers;

use App\Models\AuctionSheet;
use App\Models\AuctionSheetDetail;
use App\Models\DeviceToken;
use App\Services\FirebaseNotificationService;

class AuctionSheetObserver
{
    /**
     * Handle the AuctionSheet "created" event.
     */
    public function created(AuctionSheet $auctionSheet): void
    {
        $auctionSheetId = $auctionSheet->id;
        $details = AuctionSheetDetail::where('auction_sheet_id', $auctionSheetId)->first();

        $user_id = $details->user_id;
        $userDeviceTokens = DeviceToken::where('user_id', $user_id)->pluck('device_token');

        $data['screen'] = 'VerfifyAuc';
        $data['auction_sheet_id'] = $auctionSheetId;

        foreach ($userDeviceTokens as $token) {
            app(FirebaseNotificationService::class)->sendToDevice(
                $token,
                "Auction Sheet",
                "Auction Sheet is available to download",
                $data
            );
        }

    }

    /**
     * Handle the AuctionSheet "updated" event.
     */
    public function updated(AuctionSheet $auctionSheet): void
    {
        //
    }

    /**
     * Handle the AuctionSheet "deleted" event.
     */
    public function deleted(AuctionSheet $auctionSheet): void
    {
        //
    }

    /**
     * Handle the AuctionSheet "restored" event.
     */
    public function restored(AuctionSheet $auctionSheet): void
    {
        //
    }

    /**
     * Handle the AuctionSheet "force deleted" event.
     */
    public function forceDeleted(AuctionSheet $auctionSheet): void
    {
        //
    }
}
