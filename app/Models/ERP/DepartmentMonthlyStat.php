<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepartmentMonthlyStat extends Model
{
    protected $table = 'department_monthly_stats';

    protected $fillable = [
        'department_id',
        'month',
        'year',
        'headcount',
        'new_hires',
        'resignations',
        'turnover_rate',
        'avg_salary',
        'total_payroll',
        'absent_rate',
        'avg_kpi_score',
    ];

    protected $casts = [
        'turnover_rate' => 'decimal:2',
        'avg_salary' => 'decimal:2',
        'total_payroll' => 'decimal:2',
        'absent_rate' => 'decimal:2',
        'avg_kpi_score' => 'decimal:2',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
