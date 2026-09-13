<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    use HasFactory;

    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'user_id',
        'lang_ids',
        'budget',
        'transportation_ids',
    ];

    /**
     * attribute casts
     */
    protected function casts(): array
    {
        return [
            'lang_ids'           => 'array',
            'transportation_ids' => 'array',
        ];
    }
}
