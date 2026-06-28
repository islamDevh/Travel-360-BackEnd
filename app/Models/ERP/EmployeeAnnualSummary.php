<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeAnnualSummary extends Model
{
    protected $table = 'employee_annual_summaries';

    protected $fillable = [
        'employee_id',
        'year',
        'total_salary_paid',
        'total_allowances',
        'total_deductions',
        'leave_days_used',
        'absent_days',
        'overtime_hours',
        'avg_kpi_score',
        'performance_grade',
        'trainings_completed',
        'warnings_count',
        'rewards_count',
    ];

    protected $casts = [
        'total_salary_paid' => 'decimal:2',
        'total_allowances' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'avg_kpi_score' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
