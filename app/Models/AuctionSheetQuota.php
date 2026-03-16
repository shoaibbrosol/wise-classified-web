<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuctionSheetQuota extends Model
{
    protected $casts = [
        'user_snapshot' => 'array',
    ];
    protected $fillable = [
        'user_id',
        'quota',
        'payment_method',
        'phone_number',
        'status',
        'valid_date',
        'transaction_number',
        'user_snapshot',
        'total_quota'
    ];
    public function quotaHistory(){
        return $this->hasMany(AuctionSheetQuotaHistory::class)->orderBy('id', 'desc');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
