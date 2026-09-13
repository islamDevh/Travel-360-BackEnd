<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = [
            'العربية - Arabic',
            'الإنجليزية - English',
            'الفرنسية - French',
            'الإسبانية - Spanish',
            'الألمانية - German',
            'الإيطالية - Italian',
            'الروسية - Russian',
            'التركية - Turkish',
            'الفارسية - Persian',
            'الأردية - Urdu',
            'الهندية - Hindi',
            'البنغالية - Bengali',
            'الإندونيسية - Indonesian',
            'الماليزية - Malay',
            'الصينية - Chinese',
            'الفلبينية (تاغالوغ) - Filipino (Tagalog)',
            'السواحيلية - Swahili',
        ];

        foreach ($languages as $name) {
            Language::firstOrCreate(['name' => $name]);
        }
    }
}
