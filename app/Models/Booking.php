<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Booking extends Model
{
    use HasFactory;

    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'user_id',
        'bookable_id',
        'bookable_type',
        'status',
        'price',
        'notes',
    ];

    /**
     * the service or guide service being booked
     */
    public function bookable(): MorphTo
    {
        return $this->morphTo();
    }
}
