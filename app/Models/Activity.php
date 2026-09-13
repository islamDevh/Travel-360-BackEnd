<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Activity extends Model
{
    use HasFactory;

    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'creator_id',
        'title',
        'description',
        'price',
    ];

    /**
     * the admin who created this activity
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /**
     * the categories this activity is classified under
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'activity_categories');
    }
}
