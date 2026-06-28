<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerformanceReview extends Model
{
    protected $table = 'performance_reviews';

    protected $fillable = [
        'employee_id',
        'reviewer_id',
        'period_start',
        'period_end',
        'overall_score',
        'grade',
        'status',
        'comments',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'overall_score' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'reviewer_id');
    }

    public function kpiScores(): HasMany
    {
        return $this->hasMany(EmployeeKpiScore::class, 'review_id');
    }
}
