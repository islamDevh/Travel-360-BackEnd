<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class GuideApp extends Model implements HasMedia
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
        'years_experience',
        'langs',
        'car_type',
        'driving_license_expiry',
        'car_number',
        'country_id',
        'area_id',
        'status',
        'comment',
        'reviewed_by',
        'reviewed_at',
    ];

    /**
     * attribute casts
     */
    protected function casts(): array
    {
        return [
            'langs'                  => 'array',
            'driving_license_expiry' => 'date',
            'reviewed_at'            => 'datetime',
        ];
    }

    /**
     * register the media collections used by the guide application
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
        $this->addMediaCollection('cv')->singleFile();
        $this->addMediaCollection('driving_license')->singleFile();
    }

    /**
     * the user who submitted this application
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * the country selected in this application
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * the Saudi area selected in this application
     */
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    /**
     * the admin who approved/rejected this application
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
