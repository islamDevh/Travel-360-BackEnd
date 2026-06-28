<?php
namespace Database\Seeders\ERP;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DisciplinarySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $empIds   = DB::table('employees')->where('status', 'active')->pluck('id')->toArray();
        $managers = DB::table('employees')->where('status', 'active')->inRandomOrder()->take(15)->pluck('id')->toArray();

        $warningReasons = [
            'verbal'  => ['التأخر المتكرر في الحضور', 'عدم الالتزام بالزي الرسمي', 'التساهل في إتمام المهام'],
            'written' => ['الغياب بدون إذن لأكثر من يومين', 'عدم الالتزام بتعليمات المدير المباشر', 'سوء التعامل مع الزملاء'],
            'final'   => ['تكرار المخالفات بعد الإنذار المكتوب', 'الإهمال المتعمد في أداء المهام', 'الإضرار بممتلكات الشركة'],
        ];

        // 60 warnings
        for ($i = 0; $i < 60; $i++) {
            $type = ['verbal','verbal','written','final'][rand(0,3)];
            DB::table('warnings')->insert([
                'employee_id' => $empIds[array_rand($empIds)],
                'issued_by'   => !empty($managers) ? $managers[array_rand($managers)] : null,
                'type'        => $type,
                'reason'      => $warningReasons[$type][array_rand($warningReasons[$type])],
                'date'        => Carbon::now()->subDays(rand(10, 500))->toDateString(),
                'status'      => ['active','active','resolved'][rand(0,2)],
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // 80 rewards
        $rewardReasons = [
            'financial'   => ['إنجاز المشروع قبل الموعد المحدد', 'تحقيق أعلى مبيعات في الشهر', 'تميز في خدمة العملاء'],
            'certificate' => ['الموظف المثالي للشهر', 'الالتزام الكامل بمعايير الجودة', 'التدريب والتطوير المستمر'],
            'promotion'   => ['الترقي لمنصب أعلى بعد تفوق ملحوظ'],
            'other'       => ['شكر وتقدير من الإدارة العليا', 'الاقتراح الإبداعي الذي وفّر تكاليف الشركة'],
        ];

        for ($i = 0; $i < 80; $i++) {
            $type = ['financial','financial','certificate','certificate','promotion','other'][rand(0,5)];
            DB::table('rewards')->insert([
                'employee_id' => $empIds[array_rand($empIds)],
                'approved_by' => !empty($managers) ? $managers[array_rand($managers)] : null,
                'type'        => $type,
                'amount'      => $type === 'financial' ? rand(500, 5000) : null,
                'reason'      => $rewardReasons[$type][array_rand($rewardReasons[$type])],
                'date'        => Carbon::now()->subDays(rand(10, 500))->toDateString(),
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }
    }
}
