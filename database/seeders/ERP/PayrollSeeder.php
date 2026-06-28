<?php
namespace Database\Seeders\ERP;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PayrollSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        for ($month = 1; $month <= 12; $month++) {
            $payrollId = DB::table('payrolls')->insertGetId([
                'month'        => $month,
                'year'         => 2025,
                'status'       => $month <= 6 ? 'paid' : ($month <= 9 ? 'approved' : 'processed'),
                'notes'        => "مسيرة رواتب شهر $month / 2025",
                'processed_by' => null,
                'processed_at' => now()->subMonths(13 - $month),
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);

            $employees = DB::table('employees')
                ->join('employee_contracts', function($j) {
                    $j->on('employees.id', '=', 'employee_contracts.employee_id')
                      ->where('employee_contracts.is_current', 1);
                })
                ->select('employees.id', 'employee_contracts.basic_salary')
                ->where(function($q) use ($month) {
                    $q->whereNull('employees.termination_date')
                      ->orWhereRaw("MONTH(employees.termination_date) > ?", [$month]);
                })
                ->get();

            $housingId   = DB::table('salary_components')->where('name', 'بدل السكن')->value('id');
            $transportId = DB::table('salary_components')->where('name', 'بدل المواصلات')->value('id');
            $insuranceId = DB::table('salary_components')->where('name', 'التأمينات الاجتماعية')->value('id');

            $batch = [];
            foreach ($employees as $emp) {
                $basic     = (float)$emp->basic_salary;
                $housing   = $basic * 0.25;
                $transport = 500.00;
                $allowances = $housing + $transport;
                $insurance  = $basic * 0.09;
                $absentDays = rand(0, 3);
                $deductions = $insurance + ($absentDays * ($basic / 22));
                $advanceDeduct = 0;
                $net = $basic + $allowances - $deductions - $advanceDeduct;
                $workingDays = 22 - $absentDays;
                $overtime = rand(0, 20) * 0.5;

                $batch[] = [
                    'payroll_id'        => $payrollId,
                    'employee_id'       => $emp->id,
                    'basic_salary'      => $basic,
                    'total_allowances'  => $allowances,
                    'total_deductions'  => $deductions,
                    'advance_deduction' => $advanceDeduct,
                    'net_salary'        => $net,
                    'working_days'      => $workingDays,
                    'absent_days'       => $absentDays,
                    'overtime_hours'    => $overtime,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ];

                if (count($batch) >= 100) {
                    DB::table('payroll_items')->insert($batch);
                    $batch = [];
                }
            }
            if (!empty($batch)) {
                DB::table('payroll_items')->insert($batch);
            }
        }

        // Seed 30 advances
        $now = now();
        $empIds = DB::table('employees')->where('status', 'active')->pluck('id')->toArray();
        $managers = DB::table('employees')->whereNotNull('manager_id')->inRandomOrder()->take(5)->pluck('id')->toArray();

        for ($i = 0; $i < 30; $i++) {
            $empId = $empIds[array_rand($empIds)];
            $amount = rand(2, 10) * 1000;
            DB::table('advances')->insert([
                'employee_id'      => $empId,
                'amount'           => $amount,
                'reason'           => ['ظروف عائلية طارئة', 'علاج طبي', 'سداد ديون', 'مناسبة اجتماعية', 'شراء سيارة'][rand(0,4)],
                'request_date'     => now()->subDays(rand(10, 300))->toDateString(),
                'approved_by'      => !empty($managers) ? $managers[array_rand($managers)] : null,
                'status'           => ['approved','approved','approved','completed','rejected'][rand(0,4)],
                'installments'     => rand(3, 12),
                'deduction_start'  => now()->subDays(rand(1, 90))->toDateString(),
                'remaining_amount' => rand(0, $amount),
                'created_at'       => $now,
                'updated_at'       => $now,
            ]);
        }
    }
}
