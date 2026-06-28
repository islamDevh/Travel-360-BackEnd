<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('shifts')->insert([
            ['name' => 'الوردية الصباحية', 'start_time' => '08:00:00', 'end_time' => '16:00:00', 'working_hours' => 8.00, 'break_minutes' => 60, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'الوردية المسائية', 'start_time' => '16:00:00', 'end_time' => '00:00:00', 'working_hours' => 8.00, 'break_minutes' => 60, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'الوردية الليلية',  'start_time' => '00:00:00', 'end_time' => '08:00:00', 'working_hours' => 8.00, 'break_minutes' => 60, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
