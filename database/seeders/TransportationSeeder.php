<?php

namespace Database\Seeders;

use App\Models\Transportation;
use Illuminate\Database\Seeder;

class TransportationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transportations = [
            'سيارة خاصة - Private Car',
            'سيارة أجرة - Taxi',
            'حافلة - Bus',
            'قطار - Train',
            'مترو - Metro',
            'طائرة - Plane',
            'دراجة - Bicycle',
            'دراجة نارية - Motorcycle',
            'مشي - Walking',
        ];

        foreach ($transportations as $name) {
            Transportation::firstOrCreate(['name' => $name]);
        }
    }
}
