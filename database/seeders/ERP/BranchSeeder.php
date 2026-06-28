<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            ['name' => 'المقر الرئيسي',       'city' => 'الرياض',          'address' => 'طريق الملك فهد، حي العليا',          'phone' => '0112345678', 'email' => 'main@company.sa',    'is_active' => 1],
            ['name' => 'فرع جدة',             'city' => 'جدة',             'address' => 'شارع التحلية، حي الروضة',            'phone' => '0122345678', 'email' => 'jeddah@company.sa',  'is_active' => 1],
            ['name' => 'فرع الدمام',           'city' => 'الدمام',          'address' => 'شارع الأمير محمد، حي الشاطئ',        'phone' => '0132345678', 'email' => 'dammam@company.sa',  'is_active' => 1],
            ['name' => 'فرع مكة المكرمة',     'city' => 'مكة المكرمة',     'address' => 'جبل عمر، المنطقة المركزية',          'phone' => '0122445678', 'email' => 'makkah@company.sa',  'is_active' => 1],
            ['name' => 'فرع المدينة المنورة', 'city' => 'المدينة المنورة', 'address' => 'شارع أبي ذر، حي العزيزية',           'phone' => '0148345678', 'email' => 'madinah@company.sa', 'is_active' => 1],
        ];

        DB::table('branches')->insert(
            array_map(
                fn($b) => array_merge($b, [
                    'manager_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]),
                $branches
            )
        );
    }
}
