<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AssetCategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('asset_categories')->insert([
            ['name' => 'أجهزة الحاسب الآلي',                 'depreciation_rate' => 25.00, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'الأثاث المكتبي',                      'depreciation_rate' => 10.00, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'سيارات الشركة',                       'depreciation_rate' => 20.00, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'أجهزة الهاتف والاتصالات',             'depreciation_rate' => 33.00, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'معدات الإنتاج والمستودعات',           'depreciation_rate' => 15.00, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
