<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $now   = now();
        $depts = DB::table('departments')->pluck('id', 'name');

        $positions = [
            // الموارد البشرية
            ['name' => 'مدير الموارد البشرية',      'department_id' => $depts['الموارد البشرية'],      'grade' => 8,  'min_salary' => 18000, 'max_salary' => 25000],
            ['name' => 'أخصائي موارد بشرية',        'department_id' => $depts['الموارد البشرية'],      'grade' => 5,  'min_salary' => 8000,  'max_salary' => 14000],
            ['name' => 'مسؤول الرواتب',             'department_id' => $depts['الموارد البشرية'],      'grade' => 4,  'min_salary' => 7000,  'max_salary' => 11000],
            // التدريب والتطوير
            ['name' => 'مدير التدريب',              'department_id' => $depts['التدريب والتطوير'],      'grade' => 7,  'min_salary' => 15000, 'max_salary' => 20000],
            ['name' => 'أخصائي تدريب',              'department_id' => $depts['التدريب والتطوير'],      'grade' => 4,  'min_salary' => 7000,  'max_salary' => 12000],
            // التوظيف وجذب المواهب
            ['name' => 'مسؤول التوظيف',             'department_id' => $depts['التوظيف وجذب المواهب'], 'grade' => 4,  'min_salary' => 7000,  'max_salary' => 11000],
            ['name' => 'أخصائي اكتساب المواهب',     'department_id' => $depts['التوظيف وجذب المواهب'], 'grade' => 5,  'min_salary' => 9000,  'max_salary' => 14000],
            // المالية والمحاسبة
            ['name' => 'مدير مالي',                 'department_id' => $depts['المالية والمحاسبة'],     'grade' => 9,  'min_salary' => 22000, 'max_salary' => 35000],
            ['name' => 'محاسب أول',                 'department_id' => $depts['المالية والمحاسبة'],     'grade' => 6,  'min_salary' => 12000, 'max_salary' => 18000],
            ['name' => 'محاسب',                     'department_id' => $depts['المالية والمحاسبة'],     'grade' => 4,  'min_salary' => 7000,  'max_salary' => 12000],
            ['name' => 'محلل مالي',                 'department_id' => $depts['المالية والمحاسبة'],     'grade' => 6,  'min_salary' => 12000, 'max_salary' => 18000],
            // تقنية المعلومات
            ['name' => 'مدير تقنية المعلومات',      'department_id' => $depts['تقنية المعلومات'],       'grade' => 9,  'min_salary' => 22000, 'max_salary' => 35000],
            ['name' => 'مطور تطبيقات',              'department_id' => $depts['تقنية المعلومات'],       'grade' => 6,  'min_salary' => 12000, 'max_salary' => 20000],
            ['name' => 'مطور واجهة خلفية',          'department_id' => $depts['تقنية المعلومات'],       'grade' => 6,  'min_salary' => 12000, 'max_salary' => 20000],
            ['name' => 'مطور واجهة أمامية',         'department_id' => $depts['تقنية المعلومات'],       'grade' => 5,  'min_salary' => 10000, 'max_salary' => 17000],
            ['name' => 'محلل بيانات',               'department_id' => $depts['تقنية المعلومات'],       'grade' => 6,  'min_salary' => 12000, 'max_salary' => 18000],
            // الدعم الفني
            ['name' => 'مسؤول دعم فني',             'department_id' => $depts['الدعم الفني'],           'grade' => 3,  'min_salary' => 5000,  'max_salary' => 9000],
            // المبيعات والتسويق
            ['name' => 'مدير المبيعات',             'department_id' => $depts['المبيعات والتسويق'],     'grade' => 8,  'min_salary' => 18000, 'max_salary' => 28000],
            ['name' => 'مندوب مبيعات',              'department_id' => $depts['المبيعات والتسويق'],     'grade' => 4,  'min_salary' => 7000,  'max_salary' => 12000],
            ['name' => 'مسؤول تسويق رقمي',         'department_id' => $depts['المبيعات والتسويق'],     'grade' => 5,  'min_salary' => 8000,  'max_salary' => 14000],
            // خدمة العملاء
            ['name' => 'مدير خدمة العملاء',         'department_id' => $depts['خدمة العملاء'],          'grade' => 7,  'min_salary' => 14000, 'max_salary' => 22000],
            ['name' => 'موظف خدمة عملاء',           'department_id' => $depts['خدمة العملاء'],          'grade' => 3,  'min_salary' => 5000,  'max_salary' => 8000],
            // المشتريات والمستودعات
            ['name' => 'مدير المشتريات',            'department_id' => $depts['المشتريات والمستودعات'], 'grade' => 7,  'min_salary' => 14000, 'max_salary' => 22000],
            ['name' => 'أخصائي مشتريات',            'department_id' => $depts['المشتريات والمستودعات'], 'grade' => 5,  'min_salary' => 8000,  'max_salary' => 13000],
            ['name' => 'أمين مستودع',               'department_id' => $depts['المشتريات والمستودعات'], 'grade' => 3,  'min_salary' => 5000,  'max_salary' => 8000],
            // الإنتاج والعمليات
            ['name' => 'مدير الإنتاج',              'department_id' => $depts['الإنتاج والعمليات'],     'grade' => 8,  'min_salary' => 16000, 'max_salary' => 25000],
            ['name' => 'مشرف إنتاج',               'department_id' => $depts['الإنتاج والعمليات'],     'grade' => 5,  'min_salary' => 9000,  'max_salary' => 15000],
            // الجودة والرقابة
            ['name' => 'مدير الجودة',               'department_id' => $depts['الجودة والرقابة'],       'grade' => 7,  'min_salary' => 14000, 'max_salary' => 22000],
            ['name' => 'مفتش جودة',                 'department_id' => $depts['الجودة والرقابة'],       'grade' => 4,  'min_salary' => 7000,  'max_salary' => 12000],
            // الشؤون القانونية
            ['name' => 'محامي أول',                 'department_id' => $depts['الشؤون القانونية'],      'grade' => 8,  'min_salary' => 18000, 'max_salary' => 30000],
            // الإدارة العامة
            ['name' => 'مدير عام',                  'department_id' => $depts['الإدارة العامة'],        'grade' => 10, 'min_salary' => 35000, 'max_salary' => 60000],
            ['name' => 'سكرتير تنفيذي',             'department_id' => $depts['الإدارة العامة'],        'grade' => 5,  'min_salary' => 9000,  'max_salary' => 15000],
            ['name' => 'موظف إداري',                'department_id' => $depts['الإدارة العامة'],        'grade' => 3,  'min_salary' => 5000,  'max_salary' => 8000],
            // الأمن والسلامة
            ['name' => 'مسؤول الأمن والسلامة',      'department_id' => $depts['الأمن والسلامة'],        'grade' => 5,  'min_salary' => 8000,  'max_salary' => 13000],
        ];

        foreach ($positions as $pos) {
            DB::table('positions')->insert(array_merge($pos, [
                'description' => null,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]));
        }
    }
}
