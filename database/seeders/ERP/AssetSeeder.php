<?php
namespace Database\Seeders\ERP;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $cats = DB::table('asset_categories')->pluck('id', 'name');
        $empIds = DB::table('employees')->where('status', 'active')->pluck('id')->toArray();

        $assetTemplates = [
            ['name'=>'لابتوب Dell XPS 15',      'cat'=>'أجهزة الحاسب الآلي',          'price'=>5500,   'count'=>12],
            ['name'=>'لابتوب MacBook Pro',       'cat'=>'أجهزة الحاسب الآلي',          'price'=>8000,   'count'=>8],
            ['name'=>'مكتب مدير',                'cat'=>'الأثاث المكتبي',               'price'=>2500,   'count'=>5],
            ['name'=>'كرسي مكتب مريح',           'cat'=>'الأثاث المكتبي',               'price'=>1200,   'count'=>8],
            ['name'=>'سيارة تويوتا كامري 2023',  'cat'=>'سيارات الشركة',               'price'=>85000,  'count'=>4],
            ['name'=>'سيارة نيسان باترول',        'cat'=>'سيارات الشركة',               'price'=>150000, 'count'=>3],
            ['name'=>'هاتف iPhone 14',           'cat'=>'أجهزة الهاتف والاتصالات',     'price'=>3500,   'count'=>6],
            ['name'=>'هاتف Samsung Galaxy S23',  'cat'=>'أجهزة الهاتف والاتصالات',     'price'=>2800,   'count'=>4],
        ];

        $assetIds = [];
        $assetNum = 1;
        foreach ($assetTemplates as $tmpl) {
            $catId = $cats[$tmpl['cat']] ?? 1;
            for ($j = 0; $j < $tmpl['count']; $j++) {
                $purchasePrice = $tmpl['price'];
                $purchaseDate  = Carbon::now()->subYears(rand(1, 4))->subDays(rand(0, 365));
                $currentValue  = $purchasePrice * (rand(40, 95) / 100);

                $id = DB::table('assets')->insertGetId([
                    'name'           => $tmpl['name'],
                    'code'           => 'AST-' . str_pad((string)$assetNum++, 4, '0', STR_PAD_LEFT),
                    'category_id'    => $catId,
                    'purchase_date'  => $purchaseDate->toDateString(),
                    'purchase_price' => $purchasePrice,
                    'current_value'  => $currentValue,
                    'status'         => ['available','assigned','assigned','assigned'][rand(0,3)],
                    'serial_number'  => strtoupper(substr(md5(uniqid()), 0, 10)),
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
                $assetIds[] = $id;
            }
        }

        // Assign assets to employees
        $assigned = [];
        foreach ($assetIds as $assetId) {
            $status = DB::table('assets')->where('id', $assetId)->value('status');
            if ($status !== 'assigned') continue;
            $empId = $empIds[array_rand($empIds)];
            if (isset($assigned[$assetId])) continue;
            $assigned[$assetId] = true;
            $assignDate = Carbon::now()->subDays(rand(30, 500))->toDateString();
            DB::table('asset_assignments')->insert([
                'asset_id'                => $assetId,
                'employee_id'             => $empId,
                'assignment_date'         => $assignDate,
                'return_date'             => null,
                'condition_on_assignment' => ['excellent','good','good'][rand(0,2)],
                'condition_on_return'     => null,
                'notes'                   => null,
                'created_at'              => $now,
                'updated_at'              => $now,
            ]);
        }
    }
}
