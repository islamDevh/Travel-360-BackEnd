<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $areas = [
            'الرياض - Riyadh',
            'مكة المكرمة - Mecca (Makkah)',
            'المدينة المنورة - Medina (Madinah)',
            'المنطقة الشرقية - Eastern Province',
            'عسير - Asir',
            'جازان - Jizan',
            'نجران - Najran',
            'الباحة - Al Baha',
            'الجوف - Al Jouf',
            'الحدود الشمالية - Northern Borders',
            'تبوك - Tabuk',
            'حائل - Hail',
            'القصيم - Qassim',
        ];

        foreach ($areas as $area) {
            Area::firstOrCreate(['name' => $area]);
        }
    }
}
