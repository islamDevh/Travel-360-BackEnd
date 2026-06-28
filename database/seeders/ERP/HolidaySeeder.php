<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('holidays')->insert([
            ['name' => 'اليوم الوطني السعودي',        'date' => '2025-09-23', 'is_recurring' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'يوم التأسيس',                 'date' => '2025-02-22', 'is_recurring' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'عيد الفطر 1446',              'date' => '2025-03-30', 'is_recurring' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'عيد الفطر 1446 (اليوم الثاني)', 'date' => '2025-03-31', 'is_recurring' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'عيد الفطر 1446 (اليوم الثالث)', 'date' => '2025-04-01', 'is_recurring' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'عيد الأضحى 1446',             'date' => '2025-06-06', 'is_recurring' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'عيد الأضحى (اليوم الثاني)',   'date' => '2025-06-07', 'is_recurring' => 0, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'عيد الأضحى (اليوم الثالث)',   'date' => '2025-06-08', 'is_recurring' => 0, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
