<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarMelaEvent extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'type',
        'name',
        'contact_number',
        'email',
        'make',
        'model',
        'variant',
        'engine_capacity',
        'chassis_number',
        'ride_number',
        'year_of_manufacture',
        'mileage',
        'price',
        'transmission',
        'zero_to_hundred',
        'horsepower',
        'top_speed',
        'whats_cool',
        'inspection_report_path',
        'auction_sheet_report_path'
    ];
    public function carPicture(){
        return $this->hasMany(CarMelaEventPicture::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
}
