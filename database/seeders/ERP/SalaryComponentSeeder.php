<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalaryComponentSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $components = [
            ['name' => 'بدل السكن',           'type' => 'allowance', 'amount_type' => 'percentage', 'amount' => 25.00,  'is_taxable' => 0],
            ['name' => 'بدل المواصلات',       'type' => 'allowance', 'amount_type' => 'fixed',      'amount' => 500.00, 'is_taxable' => 0],
            ['name' => 'بدل الهاتف',          'type' => 'allowance', 'amount_type' => 'fixed',      'amount' => 200.00, 'is_taxable' => 0],
            ['name' => 'بدل الطعام',          'type' => 'allowance', 'amount_type' => 'fixed',      'amount' => 400.00, 'is_taxable' => 0],
            ['name' => 'بدل غلاء المعيشة',   'type' => 'allowance', 'amount_type' => 'percentage', 'amount' => 10.00,  'is_taxable' => 0],
            ['name' => 'بدل التميز',          'type' => 'allowance', 'amount_type' => 'fixed',      'amount' => 1000.00,'is_taxable' => 1],
            ['name' => 'التأمينات الاجتماعية','type' => 'deduction', 'amount_type' => 'percentage', 'amount' => 9.00,   'is_taxable' => 0],
            ['name' => 'غياب بدون إذن',       'type' => 'deduction', 'amount_type' => 'fixed',      'amount' => 0.00,   'is_taxable' => 0],
            ['name' => 'تأخير متكرر',         'type' => 'deduction', 'amount_type' => 'fixed',      'amount' => 0.00,   'is_taxable' => 0],
            ['name' => 'استقطاع السلفة',      'type' => 'deduction', 'amount_type' => 'fixed',      'amount' => 0.00,   'is_taxable' => 0],
        ];

        foreach ($components as $c) {
            DB::table('salary_components')->insert(array_merge($c, [
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
}
