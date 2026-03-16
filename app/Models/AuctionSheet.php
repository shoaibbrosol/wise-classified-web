<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuctionSheet extends Model
{
    protected $fillable = [
        'auction_id',
        'chassis_number',
        'dpf_path',
        'report_data',
    ];
}
