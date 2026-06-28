<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KpiSeeder extends Seeder
{
    public function run(): void
    {
        $now   = now();
        $depts = DB::table('departments')->pluck('id', 'name');

        $kpis = [
            ['name' => 'نسبة رضا العملاء',          'department_id' => $depts['خدمة العملاء'],          'measurement_unit' =>'%',    'target_value' => 90, 'weight' => 30],
            ['name' => 'نسبة حضور الموظفين',         'department_id' => null,                            'measurement_unit' =>'%',    'target_value' => 95, 'weight' => 20],
            ['name' => 'عدد المبيعات المُنجزة',       'department_id' => $depts['المبيعات والتسويق'],     'measurement_unit' =>'صفقة', 'target_value' => 50, 'weight' => 25],
            ['name' => 'وقت حل الطلبات الفنية',       'department_id' => $depts['الدعم الفني'],           'measurement_unit' =>'ساعة', 'target_value' => 4,  'weight' => 20],
            ['name' => 'نسبة إتمام التدريب',          'department_id' => $depts['التدريب والتطوير'],      'measurement_unit' =>'%',    'target_value' => 80, 'weight' => 15],
            ['name' => 'نسبة دوران الموظفين',         'department_id' => $depts['الموارد البشرية'],       'measurement_unit' =>'%',    'target_value' => 5,  'weight' => 20],
            ['name' => 'دقة التقارير المالية',         'department_id' => $depts['المالية والمحاسبة'],     'measurement_unit' =>'%',    'target_value' => 99, 'weight' => 25],
            ['name' => 'وقت تسليم الطلبيات',          'department_id' => $depts['المشتريات والمستودعات'], 'measurement_unit' =>'يوم',  'target_value' => 3,  'weight' => 20],
            ['name' => 'نسبة عيوب الإنتاج',           'department_id' => $depts['الإنتاج والعمليات'],     'measurement_unit' =>'%',    'target_value' => 2,  'weight' => 30],
            ['name' => 'متوسط جودة المنتج',           'department_id' => $depts['الجودة والرقابة'],       'measurement_unit' =>'درجة', 'target_value' => 85, 'weight' => 25],
        ];

        foreach ($kpis as $kpi) {
            DB::table('kpis')->insert(array_merge($kpi, [
                'description' => null,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]));
        }
    }
}
