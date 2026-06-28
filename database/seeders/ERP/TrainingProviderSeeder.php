<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrainingProviderSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('training_providers')->insert([
            ['name' => 'معهد الإدارة العامة',          'type' => 'internal', 'contact_person' => 'أحمد الغامدي',   'phone' => null, 'email' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'أكاديمية بكه للتدريب',          'type' => 'external', 'contact_person' => 'خالد العتيبي',  'phone' => null, 'email' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'مركز التدريب المهني',            'type' => 'external', 'contact_person' => 'سعد الشمري',    'phone' => null, 'email' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'شركة ماكنزي الشرق الأوسط',      'type' => 'external', 'contact_person' => 'فهد القحطاني',  'phone' => null, 'email' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'معهد الجودة الدولي',             'type' => 'external', 'contact_person' => 'عبدالله الزهراني', 'phone' => null, 'email' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
