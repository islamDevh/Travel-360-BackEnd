<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('leave_types')->insert([
            ['name' => 'إجازة سنوية',  'days_per_year' => 21, 'is_paid' => 1, 'requires_approval' => 1, 'applicable_gender' => 'all',    'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'إجازة مرضية',  'days_per_year' => 30, 'is_paid' => 1, 'requires_approval' => 0, 'applicable_gender' => 'all',    'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'إجازة طارئة',  'days_per_year' => 3,  'is_paid' => 1, 'requires_approval' => 0, 'applicable_gender' => 'all',    'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'إجازة أمومة',  'days_per_year' => 70, 'is_paid' => 1, 'requires_approval' => 1, 'applicable_gender' => 'female', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'إجازة أبوة',   'days_per_year' => 3,  'is_paid' => 1, 'requires_approval' => 1, 'applicable_gender' => 'male',   'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'إجازة الحج',   'days_per_year' => 20, 'is_paid' => 1, 'requires_approval' => 1, 'applicable_gender' => 'all',    'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
