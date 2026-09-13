<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'user_id',
        'fcm_token',
        'device_type',
    ];

    /**
     * the owner of this device
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
