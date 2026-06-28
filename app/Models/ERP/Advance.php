<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Advance extends Model
{
    protected $table = 'advances';

    protected $fillable = [
        'employee_id',
        'amount',
        'reason',
        'request_date',
        'approved_by',
        'status',
        'installments',
        'deduction_start',
        'remaining_amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'request_date' => 'date',
        'deduction_start' => 'date',
        'remaining_amount' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'approved_by');
    }
}
