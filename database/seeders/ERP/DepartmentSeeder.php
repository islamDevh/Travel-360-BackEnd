<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $parents = [
            ['name' => 'الموارد البشرية',          'branch_id' => 1, 'parent_id' => null],
            ['name' => 'المالية والمحاسبة',         'branch_id' => 1, 'parent_id' => null],
            ['name' => 'تقنية المعلومات',           'branch_id' => 1, 'parent_id' => null],
            ['name' => 'المبيعات والتسويق',         'branch_id' => 1, 'parent_id' => null],
            ['name' => 'خدمة العملاء',             'branch_id' => 2, 'parent_id' => null],
            ['name' => 'المشتريات والمستودعات',     'branch_id' => 1, 'parent_id' => null],
            ['name' => 'الإنتاج والعمليات',         'branch_id' => 3, 'parent_id' => null],
            ['name' => 'الجودة والرقابة',           'branch_id' => 3, 'parent_id' => null],
            ['name' => 'الشؤون القانونية',          'branch_id' => 1, 'parent_id' => null],
            ['name' => 'الإدارة العامة',            'branch_id' => 1, 'parent_id' => null],
            ['name' => 'الأمن والسلامة',            'branch_id' => 1, 'parent_id' => null],
            ['name' => 'الشؤون الإدارية',           'branch_id' => 2, 'parent_id' => null],
        ];

        foreach ($parents as $dept) {
            DB::table('departments')->insert(array_merge($dept, [
                'description' => null,
                'manager_id'  => null,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]));
        }

        $hrId  = DB::table('departments')->where('name', 'الموارد البشرية')->value('id');
        $itId  = DB::table('departments')->where('name', 'تقنية المعلومات')->value('id');

        $subs = [
            ['name' => 'التدريب والتطوير',       'branch_id' => 1, 'parent_id' => $hrId],
            ['name' => 'التوظيف وجذب المواهب',   'branch_id' => 1, 'parent_id' => $hrId],
            ['name' => 'الدعم الفني',            'branch_id' => 1, 'parent_id' => $itId],
        ];

        foreach ($subs as $dept) {
            DB::table('departments')->insert(array_merge($dept, [
                'description' => null,
                'manager_id'  => null,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]));
        }
    }
}
