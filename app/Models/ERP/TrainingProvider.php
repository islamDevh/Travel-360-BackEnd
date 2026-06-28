<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingProvider extends Model
{
    protected $table = 'training_providers';

    protected $fillable = [
        'name',
        'type',
        'contact_person',
        'phone',
        'email',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function courses(): HasMany
    {
        return $this->hasMany(TrainingCourse::class, 'provider_id');
    }
}
