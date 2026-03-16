<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuctionSheetQuotaHistory extends Model
{
    protected $fillable = [
        'auction_sheet_quota_id',
        'old_quota',
        'quota',
        'payment_method',
        'payment_status',
        'transaction_number',
        'image1',
        'image2',
        'valid_date'
    ];
    public function auctionSheetQuota(){
        return $this->belongsTo(AuctionSheetQuota::class);
    }
}
