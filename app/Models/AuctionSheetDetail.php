<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuctionSheetDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'name',
        'email',
        'phone_number',
        'chassis_number',
        'payment_method',
        'payment_status',
        'transaction_number',
        'image1',
        'image2',
        'auction_sheet_id',
        'auction_sheet_quota_id',
        'user_id',
        'source',
        'auction_sheet_hash_id',
    ];

    public static function getNextId()
    {
        $lastRecord = self::orderBy('id', 'desc')->first();

        if ($lastRecord) {
            return $lastRecord->id + 1;
        } else {
            return 1;
        }
    }

    public function auctionSheet()
    {
        return $this->belongsTo(AuctionSheet::class);
    }

    public function setPaymentMethodAttribute($value)
    {
        $this->attributes['payment_method'] = $value === 'direct-bank' ? 'bank_transfer' : $value;
    }
}
