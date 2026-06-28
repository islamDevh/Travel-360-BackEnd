<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeKpiScore extends Model
{
    protected $table = 'employee_kpi_scores';

    protected $fillable = [
        'review_id',
        'kpi_id',
        'employee_id',
        'target',
        'actual',
        'score',
    ];

    protected $casts = [
        'target' => 'decimal:2',
        'actual' => 'decimal:2',
        'score' => 'decimal:2',
    ];

    public function review(): BelongsTo
    {
        return $this->belongsTo(PerformanceReview::class);
    }

    public function kpi(): BelongsTo
    {
        return $this->belongsTo(Kpi::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
