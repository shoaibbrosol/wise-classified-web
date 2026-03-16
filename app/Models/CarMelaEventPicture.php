<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarMelaEventPicture extends Model
{
    protected $fillable = [
        'id',
        'car_mela_event_id',
        'name',
        'small_path',
        'larg_path',
    ];
}
