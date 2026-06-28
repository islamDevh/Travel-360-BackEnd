<?php

namespace App\Models\ERP;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeProfile extends Model
{
    protected $table = 'employee_profiles';

    protected $fillable = [
        'employee_id',
        'phone',
        'personal_email',
        'address',
        'city',
        'nationality',
        'marital_status',
        'education_level',
        'military_status',
        'emergency_contact_name',
        'emergency_contact_phone',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
