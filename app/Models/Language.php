<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Language extends Model
{
    use HasFactory;

    /**
     * mass assignable attributes
     */
    protected $fillable = [
        'name',
        'code',
        'is_active',
    ];

    /**
     * attribute casts
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * the guides that speak this language.
     *
     * Not a real Eloquent relation: `langs` is stored as a JSON array of
     * language ids on the `guides` table, not a `language_id` foreign key.
     */
    public function guides(): Collection
    {
        return Guide::whereJsonContains('langs', (string) $this->id)->get();
    }
}
