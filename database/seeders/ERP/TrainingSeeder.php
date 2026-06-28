<?php
namespace Database\Seeders\ERP;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TrainingSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $providers = DB::table('training_providers')->pluck('id', 'name');

        $courses = [
            ['name'=>'إدارة الوقت والإنتاجية الشخصية',  'provider'=>'معهد الإدارة العامة',         'category'=>'مهارات شخصية',     'hours'=>16, 'cost'=>1500],
            ['name'=>'أساسيات Excel للمحاسبين',           'provider'=>'مركز التدريب المهني',          'category'=>'مهارات تقنية',     'hours'=>24, 'cost'=>2000],
            ['name'=>'برمجة تطبيقات الويب - Laravel',     'provider'=>'مركز التدريب المهني',          'category'=>'تقنية المعلومات', 'hours'=>40, 'cost'=>3500],
            ['name'=>'فن التفاوض والإقناع',               'provider'=>'أكاديمية بكه للتدريب',         'category'=>'مهارات إدارية',   'hours'=>16, 'cost'=>2500],
            ['name'=>'خدمة العملاء الاحترافية',           'provider'=>'أكاديمية بكه للتدريب',         'category'=>'خدمة العملاء',    'hours'=>20, 'cost'=>1800],
            ['name'=>'إدارة المستودعات والمخزون',          'provider'=>'معهد الإدارة العامة',          'category'=>'العمليات',         'hours'=>24, 'cost'=>2200],
            ['name'=>'الصحة والسلامة المهنية',            'provider'=>'معهد الجودة الدولي',           'category'=>'الأمن والسلامة',  'hours'=>16, 'cost'=>1500],
            ['name'=>'القيادة الإدارية وبناء الفرق',       'provider'=>'شركة ماكنزي الشرق الأوسط',    'category'=>'مهارات إدارية',   'hours'=>32, 'cost'=>8000],
            ['name'=>'التحليل المالي ورفع التقارير',       'provider'=>'أكاديمية بكه للتدريب',         'category'=>'المالية',          'hours'=>24, 'cost'=>3000],
            ['name'=>'حماية البيانات الشخصية والأمن السيبراني', 'provider'=>'مركز التدريب المهني',   'category'=>'تقنية المعلومات', 'hours'=>16, 'cost'=>2500],
        ];

        $courseIds = [];
        $start = Carbon::parse('2024-01-01');
        foreach ($courses as $idx => $course) {
            $courseStart = $start->copy()->addMonths($idx + 1);
            $courseEnd   = $courseStart->copy()->addDays(rand(3, 14));
            $id = DB::table('training_courses')->insertGetId([
                'name'        => $course['name'],
                'description' => null,
                'provider_id' => $providers[$course['provider']] ?? 1,
                'category'    => $course['category'],
                'hours'       => $course['hours'],
                'cost'        => $course['cost'],
                'start_date'  => $courseStart->toDateString(),
                'end_date'    => $courseEnd->toDateString(),
                'location'    => ['الرياض','جدة','أونلاين'][rand(0,2)],
                'capacity'    => rand(15, 30),
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
            $courseIds[] = $id;
        }

        // Enroll employees (avg 3 courses each for 100 employees = ~300 enrollments)
        $empIds = DB::table('employees')->where('status', 'active')->pluck('id')->toArray();
        $enrolled = [];

        for ($i = 0; $i < 300; $i++) {
            $empId   = $empIds[array_rand($empIds)];
            $courseId = $courseIds[array_rand($courseIds)];
            $key = "{$empId}-{$courseId}";
            if (isset($enrolled[$key])) continue;
            $enrolled[$key] = true;

            $status = ['completed','completed','enrolled','failed','cancelled'][rand(0,4)];
            $enrollDate = Carbon::now()->subDays(rand(30, 365))->toDateString();
            $complDate  = $status === 'completed' ? Carbon::parse($enrollDate)->addDays(rand(7, 30))->toDateString() : null;

            DB::table('training_enrollments')->insert([
                'employee_id'        => $empId,
                'course_id'          => $courseId,
                'status'             => $status,
                'enrollment_date'    => $enrollDate,
                'completion_date'    => $complDate,
                'score'              => $status === 'completed' ? rand(60, 100) + rand(0,9)*0.1 : null,
                'certificate_number' => $status === 'completed' ? 'CERT-' . strtoupper(substr(md5(uniqid()), 0, 8)) : null,
                'created_at'         => $now,
                'updated_at'         => $now,
            ]);
        }
    }
}
