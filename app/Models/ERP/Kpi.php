<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kpi extends Model
{
    protected $table = 'kpis';

    protected $fillable = [
        'name',
        'description',
        'measurement_unit',
        'target_value',
        'weight',
        'department_id',
        'is_active',
    ];

    protected $casts = [
        'target_value' => 'decimal:2',
        'weight' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function employeeScores(): HasMany
    {
        return $this->hasMany(EmployeeKpiScore::class, 'kpi_id');
    }
}
