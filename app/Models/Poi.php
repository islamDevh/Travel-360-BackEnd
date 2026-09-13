<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Poi extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'name',
        'lat',
        'lng',
        'rating',
    ];

    /**
     * register the media collections used by the POI
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    }

    /**
     * the categories this POI belongs to
     */
    public function poiCategories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'poi_categories');
    }
}
