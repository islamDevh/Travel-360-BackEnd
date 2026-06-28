<?php
namespace Database\Seeders\ERP;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LeaveSeeder extends Seeder
{
    public function run(): void
    {
        $now   = now();
        $emps  = DB::table('employees')->whereIn('status', ['active', 'inactive'])->get(['id', 'gender']);
        $types = DB::table('leave_types')->get(['id', 'applicable_gender', 'days_per_year'])->keyBy('id');
        $managers = DB::table('employees')->where('status', 'active')->inRandomOrder()->take(10)->pluck('id')->toArray();

        $reasons = [
            'إجازة سنوية' => ['سفر عائلي', 'قضاء إجازة خارج المملكة', 'زيارة الأهل'],
            'إجازة مرضية' => ['مراجعة طبية', 'عملية جراحية', 'وعكة صحية'],
            'إجازة طارئة' => ['وفاة أحد الأقارب', 'ظروف عائلية طارئة', 'حادث طارئ'],
            'إجازة حج'    => ['أداء فريضة الحج'],
        ];

        $count = 0;
        foreach ($emps as $emp) {
            $numRequests = rand(1, 5);
            for ($r = 0; $r < $numRequests; $r++) {
                // Pick a compatible leave type
                $compatible = $types->filter(fn($t) => $t->applicable_gender === 'all' || $t->applicable_gender === $emp->gender)->values();
                if ($compatible->isEmpty()) continue;

                $leaveType = $compatible->random();
                $days = rand(1, min(7, $leaveType->days_per_year));
                $start = Carbon::now()->subDays(rand(10, 300));
                $end = $start->copy()->addDays($days - 1);
                $status = ['pending', 'approved', 'approved', 'approved', 'rejected'][rand(0, 4)];
                $approvedBy = $status === 'approved' && !empty($managers) ? $managers[array_rand($managers)] : null;

                // Get leave type name for reason
                $typeName = DB::table('leave_types')->where('id', $leaveType->id)->value('name');
                $reasonPool = $reasons[$typeName] ?? ['إجازة شخصية'];

                DB::table('leave_requests')->insert([
                    'employee_id'   => $emp->id,
                    'leave_type_id' => $leaveType->id,
                    'start_date'    => $start->toDateString(),
                    'end_date'      => $end->toDateString(),
                    'days_count'    => $days,
                    'reason'        => $reasonPool[array_rand($reasonPool)],
                    'status'        => $status,
                    'approved_by'   => $approvedBy,
                    'approved_at'   => $approvedBy ? now()->subDays(rand(1, 10)) : null,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);

                // Update balance if approved
                if ($status === 'approved') {
                    $balance = DB::table('leave_balances')
                        ->where('employee_id', $emp->id)
                        ->where('leave_type_id', $leaveType->id)
                        ->where('year', date('Y'))
                        ->first();

                    if ($balance) {
                        $newUsed = min($balance->used_days + $days, $balance->total_days);
                        DB::table('leave_balances')
                            ->where('id', $balance->id)
                            ->update([
                                'used_days'      => $newUsed,
                                'remaining_days' => $balance->total_days - $newUsed,
                                'updated_at'     => $now,
                            ]);
                    }
                }
                $count++;
            }
        }
    }
}
