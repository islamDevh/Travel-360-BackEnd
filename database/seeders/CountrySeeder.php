<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            'السعودية - Saudi Arabia',
            'الإمارات العربية المتحدة - United Arab Emirates',
            'الكويت - Kuwait',
            'البحرين - Bahrain',
            'قطر - Qatar',
            'عُمان - Oman',
            'الأردن - Jordan',
            'لبنان - Lebanon',
            'سوريا - Syria',
            'العراق - Iraq',
            'اليمن - Yemen',
            'مصر - Egypt',
            'السودان - Sudan',
            'ليبيا - Libya',
            'تونس - Tunisia',
            'الجزائر - Algeria',
            'المغرب - Morocco',
            'موريتانيا - Mauritania',
            'الصومال - Somalia',
            'جيبوتي - Djibouti',
            'جزر القمر - Comoros',
            'باكستان - Pakistan',
            'الهند - India',
            'بنغلاديش - Bangladesh',
            'الفلبين - Philippines',
            'إندونيسيا - Indonesia',
            'ماليزيا - Malaysia',
            'تركيا - Turkey',
            'إيران - Iran',
            'إثيوبيا - Ethiopia',
            'نيجيريا - Nigeria',
            'كينيا - Kenya',
            'تنزانيا - Tanzania',
            'أوغندا - Uganda',
            'غانا - Ghana',
            'جنوب أفريقيا - South Africa',
            'الولايات المتحدة - United States',
            'المملكة المتحدة - United Kingdom',
            'فرنسا - France',
            'ألمانيا - Germany',
            'إيطاليا - Italy',
            'إسبانيا - Spain',
            'روسيا - Russia',
            'الصين - China',
            'اليابان - Japan',
            'كوريا الجنوبية - South Korea',
            'البرازيل - Brazil',
            'كندا - Canada',
            'أستراليا - Australia',
            'نيوزيلندا - New Zealand',
        ];

        foreach ($countries as $name) {
            Country::firstOrCreate(['name' => $name]);
        }
    }
}
