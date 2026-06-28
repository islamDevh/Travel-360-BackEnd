<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingCourse extends Model
{
    protected $table = 'training_courses';

    protected $fillable = [
        'name',
        'description',
        'provider_id',
        'category',
        'hours',
        'cost',
        'start_date',
        'end_date',
        'location',
        'capacity',
        'is_active',
    ];

    protected $casts = [
        'hours' => 'decimal:2',
        'cost' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(TrainingProvider::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(TrainingEnrollment::class, 'course_id');
    }

    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'training_enrollments', 'course_id', 'employee_id');
    }
}
