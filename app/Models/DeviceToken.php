<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class DeviceToken extends Model
{
    protected $fillable = ['user_id', 'device_token', 'device_type', 'app_version', 'device_name'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
