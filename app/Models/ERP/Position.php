<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $table = 'positions';

    protected $fillable = [
        'name',
        'description',
        'department_id',
        'grade',
        'min_salary',
        'max_salary',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'min_salary' => 'decimal:2',
        'max_salary' => 'decimal:2',
        'grade'      => 'integer',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
