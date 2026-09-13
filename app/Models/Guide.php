<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Guide extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'experience',
        'langs',
        'years_experience',
        'driving_license_expiry',
        'car_type',
        'car_number',
        'country_id',
        'area_id',
    ];

    /**
     * attribute casts
     */
    protected function casts(): array
    {
        return [
            'langs'                  => 'array',
            'driving_license_expiry' => 'date',
        ];
    }

    /**
     * register the media collections used by the tourist guide
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
        $this->addMediaCollection('cv')->singleFile();
        $this->addMediaCollection('driving_license')->singleFile();
    }

    /**
     * the user this guide profile belongs to
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * the country selected for this guide
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * the Saudi area selected for this guide
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * the activities this guide offers (owned by the guide's user account)
     */
    public function guideActivities(): HasMany
    {
        return $this->hasMany(GuideActivity::class, 'user_id', 'user_id');
    }
}
