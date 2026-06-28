<?php
namespace Database\Seeders\ERP;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatisticsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $depts = DB::table('departments')->pluck('id')->toArray();

        // Department monthly stats for months 1-12 / 2025
        foreach ($depts as $deptId) {
            for ($month = 1; $month <= 12; $month++) {
                $headcount = DB::table('employees')
                    ->where('department_id', $deptId)
                    ->where('status', 'active')
                    ->count();

                $avgSalary = DB::table('employees')
                    ->join('employee_contracts', function ($j) {
                        $j->on('employees.id', '=', 'employee_contracts.employee_id')
                          ->where('employee_contracts.is_current', 1);
                    })
                    ->where('employees.department_id', $deptId)
                    ->avg('employee_contracts.basic_salary') ?? 0;

                $totalPayroll = DB::table('payroll_items')
                    ->join('employees', 'payroll_items.employee_id', '=', 'employees.id')
                    ->join('payrolls', 'payroll_items.payroll_id', '=', 'payrolls.id')
                    ->where('employees.department_id', $deptId)
                    ->where('payrolls.month', $month)
                    ->where('payrolls.year', 2025)
                    ->sum('payroll_items.net_salary') ?? 0;

                $avgKpi = DB::table('employee_kpi_scores')
                    ->join('employees', 'employee_kpi_scores.employee_id', '=', 'employees.id')
                    ->where('employees.department_id', $deptId)
                    ->avg('employee_kpi_scores.score');

                DB::table('department_monthly_stats')->insert([
                    'department_id' => $deptId,
                    'month'         => $month,
                    'year'          => 2025,
                    'headcount'     => $headcount,
                    'new_hires'     => rand(0, 3),
                    'resignations'  => rand(0, 1),
                    'turnover_rate' => $headcount > 0 ? round(rand(0, 5) / ($headcount ?: 1) * 100, 2) : 0,
                    'avg_salary'    => round($avgSalary, 2),
                    'total_payroll' => round($totalPayroll, 2),
                    'absent_rate'   => round(rand(2, 10), 2),
                    'avg_kpi_score' => $avgKpi ? round($avgKpi, 2) : null,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }

        // Employee annual summaries for 2024 and 2025
        $employees = DB::table('employees')->pluck('id')->toArray();

        foreach ([2024, 2025] as $year) {
            foreach ($employees as $empId) {
                $payrollData = DB::table('payroll_items')
                    ->join('payrolls', 'payroll_items.payroll_id', '=', 'payrolls.id')
                    ->where('payroll_items.employee_id', $empId)
                    ->where('payrolls.year', $year)
                    ->selectRaw('SUM(net_salary) as total_salary, SUM(total_allowances) as total_allowances, SUM(total_deductions) as total_deductions, SUM(absent_days) as absent_days, SUM(overtime_hours) as overtime_hours')
                    ->first();

                $leaveUsed = DB::table('leave_requests')
                    ->where('employee_id', $empId)
                    ->where('status', 'approved')
                    ->whereYear('start_date', $year)
                    ->sum('days_count');

                $avgKpi = DB::table('employee_kpi_scores')
                    ->join('performance_reviews', 'employee_kpi_scores.review_id', '=', 'performance_reviews.id')
                    ->where('employee_kpi_scores.employee_id', $empId)
                    ->whereYear('performance_reviews.period_start', $year)
                    ->avg('employee_kpi_scores.score');

                $perfGrade = DB::table('performance_reviews')
                    ->where('employee_id', $empId)
                    ->whereYear('period_start', $year)
                    ->where('status', 'approved')
                    ->orderBy('overall_score', 'desc')
                    ->value('grade');

                $trainings = DB::table('training_enrollments')
                    ->where('employee_id', $empId)
                    ->where('status', 'completed')
                    ->whereYear('completion_date', $year)
                    ->count();

                $warnings = DB::table('warnings')
                    ->where('employee_id', $empId)
                    ->whereYear('date', $year)
                    ->count();

                $rewards = DB::table('rewards')
                    ->where('employee_id', $empId)
                    ->whereYear('date', $year)
                    ->count();

                DB::table('employee_annual_summaries')->insert([
                    'employee_id'         => $empId,
                    'year'                => $year,
                    'total_salary_paid'   => round($payrollData->total_salary ?? 0, 2),
                    'total_allowances'    => round($payrollData->total_allowances ?? 0, 2),
                    'total_deductions'    => round($payrollData->total_deductions ?? 0, 2),
                    'leave_days_used'     => (int)($leaveUsed ?? 0),
                    'absent_days'         => (int)($payrollData->absent_days ?? 0),
                    'overtime_hours'      => round($payrollData->overtime_hours ?? 0, 2),
                    'avg_kpi_score'       => $avgKpi ? round($avgKpi, 2) : null,
                    'performance_grade'   => $perfGrade,
                    'trainings_completed' => $trainings,
                    'warnings_count'      => $warnings,
                    'rewards_count'       => $rewards,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ]);
            }
        }
    }
}
