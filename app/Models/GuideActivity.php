<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuideActivity extends Model
{
    use HasFactory;

    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'user_id',
        'activity_id',
        'price',
    ];

    /**
     * the guide (user) offering this activity
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * the general activity catalog entry this offering is based on
     */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }
}
