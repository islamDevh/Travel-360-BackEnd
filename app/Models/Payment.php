<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'payable_id',
        'payable_type',
        'amount',
        'status',
        'transaction_id',
        'paid_at',
    ];

    /**
     * attribute casts
     */
    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }
}
