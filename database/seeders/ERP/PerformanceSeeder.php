<?php
namespace Database\Seeders\ERP;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PerformanceSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $employees = DB::table('employees')->where('status', 'active')->pluck('id')->toArray();
        $kpis = DB::table('kpis')->get(['id', 'target_value'])->toArray();
        $managers = array_slice($employees, 0, 20);

        $cycles = [
            ['period_start' => '2024-01-01', 'period_end' => '2024-06-30'],
            ['period_start' => '2024-07-01', 'period_end' => '2024-12-31'],
        ];

        foreach ($cycles as $cycle) {
            foreach ($employees as $empId) {
                $reviewer = $managers[array_rand($managers)];
                $score = round(rand(50, 100) + rand(0, 9) * 0.1, 2);
                $grade = $score >= 90 ? 'A' : ($score >= 75 ? 'B' : ($score >= 60 ? 'C' : ($score >= 50 ? 'D' : 'F')));

                $reviewId = DB::table('performance_reviews')->insertGetId([
                    'employee_id'   => $empId,
                    'reviewer_id'   => $reviewer !== $empId ? $reviewer : null,
                    'period_start'  => $cycle['period_start'],
                    'period_end'    => $cycle['period_end'],
                    'overall_score' => $score,
                    'grade'         => $grade,
                    'status'        => 'approved',
                    'comments'      => ['أداء ممتاز', 'يحتاج إلى تطوير', 'أداء جيد جداً', 'ضمن المستوى المطلوب', 'مجتهد ومتعاون'][rand(0,4)],
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);

                // KPI scores (pick 3-5 KPIs per review)
                $selectedKpis = array_slice($kpis, 0, rand(3, min(5, count($kpis))));
                $kpiBatch = [];
                foreach ($selectedKpis as $kpi) {
                    $target = (float)$kpi->target_value;
                    $actual = $target * (rand(60, 130) / 100);
                    $kpiScore = min(100, ($actual / ($target ?: 1)) * 100);
                    $kpiBatch[] = [
                        'review_id'   => $reviewId,
                        'kpi_id'      => $kpi->id,
                        'employee_id' => $empId,
                        'target'      => $target,
                        'actual'      => round($actual, 2),
                        'score'       => round($kpiScore, 2),
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ];
                }
                if (!empty($kpiBatch)) DB::table('employee_kpi_scores')->insert($kpiBatch);
            }
        }
    }
}
