<?php
namespace Database\Seeders\ERP;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = DB::table('employees')
            ->whereIn('status', ['active', 'inactive'])
            ->select('id', 'hire_date', 'termination_date', 'status')
            ->get();

        $holidays = DB::table('holidays')->pluck('date')->map(fn($d) => Carbon::parse($d)->toDateString())->toArray();

        $startDate = Carbon::now()->subMonths(6)->startOfMonth();
        $endDate   = Carbon::now()->subMonth()->endOfMonth();

        $batch = [];
        $now = now();

        foreach ($employees as $emp) {
            $current = $startDate->copy();

            while ($current->lte($endDate)) {
                $dateStr = $current->toDateString();

                // Skip if before hire date or after termination
                if ($current->lt(Carbon::parse($emp->hire_date))) {
                    $current->addDay();
                    continue;
                }
                if ($emp->termination_date && $current->gt(Carbon::parse($emp->termination_date))) {
                    $current->addDay();
                    continue;
                }

                // Friday & Saturday = weekend in Saudi Arabia
                $dayOfWeek = $current->dayOfWeek; // 0=Sun, 5=Fri, 6=Sat
                if ($dayOfWeek === 5 || $dayOfWeek === 6) {
                    $batch[] = [
                        'employee_id'         => $emp->id,
                        'date'                => $dateStr,
                        'check_in'            => null,
                        'check_out'           => null,
                        'status'              => 'weekend',
                        'late_minutes'        => 0,
                        'early_leave_minutes' => 0,
                        'overtime_minutes'    => 0,
                        'notes'               => null,
                        'created_at'          => $now,
                        'updated_at'          => $now,
                    ];
                    $current->addDay();
                    continue;
                }

                // Holiday
                if (in_array($dateStr, $holidays)) {
                    $batch[] = [
                        'employee_id'         => $emp->id,
                        'date'                => $dateStr,
                        'check_in'            => null,
                        'check_out'           => null,
                        'status'              => 'holiday',
                        'late_minutes'        => 0,
                        'early_leave_minutes' => 0,
                        'overtime_minutes'    => 0,
                        'notes'               => null,
                        'created_at'          => $now,
                        'updated_at'          => $now,
                    ];
                    $current->addDay();
                    continue;
                }

                // Workday — distribute statuses
                $rand = rand(1, 100);
                if ($rand <= 5) {
                    // Absent
                    $record = ['status' => 'absent', 'check_in' => null, 'check_out' => null, 'late_minutes' => 0, 'early_leave_minutes' => 0, 'overtime_minutes' => 0];
                } elseif ($rand <= 12) {
                    // On leave
                    $record = ['status' => 'on_leave', 'check_in' => null, 'check_out' => null, 'late_minutes' => 0, 'early_leave_minutes' => 0, 'overtime_minutes' => 0];
                } elseif ($rand <= 22) {
                    // Late
                    $lateMin = rand(10, 60);
                    $checkIn  = Carbon::parse('08:00')->addMinutes($lateMin)->format('H:i:s');
                    $checkOut = Carbon::parse('16:00')->addMinutes(rand(-30, 30))->format('H:i:s');
                    $record = ['status' => 'late', 'check_in' => $checkIn, 'check_out' => $checkOut, 'late_minutes' => $lateMin, 'early_leave_minutes' => 0, 'overtime_minutes' => 0];
                } else {
                    // Present (with possible overtime)
                    $overtimeMin = rand(0, 120);
                    $checkIn  = Carbon::parse('07:' . str_pad((string)rand(45,59), 2, '0'))->format('H:i:s');
                    $checkOut = Carbon::parse('16:00')->addMinutes($overtimeMin)->format('H:i:s');
                    $record = ['status' => 'present', 'check_in' => $checkIn, 'check_out' => $checkOut, 'late_minutes' => 0, 'early_leave_minutes' => 0, 'overtime_minutes' => $overtimeMin];
                }

                $batch[] = array_merge($record, [
                    'employee_id' => $emp->id,
                    'date'        => $dateStr,
                    'notes'       => null,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);

                if (count($batch) >= 500) {
                    DB::table('attendance_records')->insert($batch);
                    $batch = [];
                }

                $current->addDay();
            }
        }

        if (!empty($batch)) {
            DB::table('attendance_records')->insert($batch);
        }
    }
}
