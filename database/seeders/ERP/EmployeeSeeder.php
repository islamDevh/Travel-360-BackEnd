<?php
namespace Database\Seeders\ERP;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $maleNames = ['محمد', 'أحمد', 'عبدالله', 'عبدالرحمن', 'خالد', 'عمر', 'سعد', 'فهد', 'نواف', 'ماجد', 'طارق', 'وليد', 'حسن', 'يوسف', 'إبراهيم', 'علي', 'عبدالعزيز', 'سلطان', 'تركي', 'زياد', 'بندر', 'راشد', 'متعب', 'نايف', 'مساعد'];
        $femaleNames = ['سارة', 'نورة', 'ريم', 'دانة', 'هند', 'لجين', 'مي', 'غادة', 'فاطمة', 'رنا', 'أسماء', 'شيماء', 'منى', 'أمل', 'هيفاء', 'ملك', 'بسمة', 'مروة', 'زينب', 'عهود', 'ديمة', 'جواهر', 'وفاء', 'حنان', 'إيمان'];
        $lastNames = ['الأحمدي', 'العتيبي', 'الشمري', 'القحطاني', 'الغامدي', 'الزهراني', 'الحربي', 'العمري', 'المالكي', 'الدوسري', 'السهلي', 'الرشيدي', 'البقمي', 'الجهني', 'الشهري', 'العنزي', 'المطيري', 'الرويلي', 'العساف', 'الصاعدي', 'البلوي', 'الحازمي', 'الخثلان', 'السبيعي', 'الفيفي'];
        $cities = ['الرياض', 'جدة', 'الدمام', 'مكة المكرمة', 'المدينة المنورة', 'الطائف', 'بريدة', 'خميس مشيط', 'تبوك', 'أبها'];

        $positions = DB::table('positions')->get(['id', 'department_id', 'min_salary', 'max_salary'])->toArray();
        $branches = DB::table('branches')->pluck('id')->toArray();
        $depts = DB::table('departments')->pluck('id')->toArray();
        $shiftId = DB::table('shifts')->where('name', 'الوردية الصباحية')->value('id');
        $leaveTypes = DB::table('leave_types')->get(['id', 'days_per_year', 'applicable_gender'])->toArray();

        $allowanceIds = DB::table('salary_components')->where('type', 'allowance')->pluck('id')->toArray();
        $deductionId = DB::table('salary_components')->where('name', 'التأمينات الاجتماعية')->value('id');

        $employeeIds = [];
        $counter = 1;

        for ($i = 1; $i <= 200; $i++) {
            $gender = ($i % 4 === 0) ? 'female' : 'male'; // ~75% male, 25% female
            $firstName = $gender === 'male'
                ? $maleNames[array_rand($maleNames)]
                : $femaleNames[array_rand($femaleNames)];
            $lastName = $lastNames[array_rand($lastNames)];

            $position = $positions[array_rand($positions)];
            $basicSalary = rand((int)$position->min_salary, (int)$position->max_salary);
            $branchId = $branches[array_rand($branches)];

            $hireDate = Carbon::now()->subYears(rand(1, 10))->subDays(rand(0, 365))->toDateString();
            $dob = Carbon::now()->subYears(rand(25, 52))->subDays(rand(0, 365))->toDateString();

            // 90% active, 5% resigned, 3% inactive, 2% suspended
            $statuses = array_merge(array_fill(0, 90, 'active'), array_fill(0, 5, 'resigned'), array_fill(0, 3, 'inactive'), array_fill(0, 2, 'suspended'));
            $status = $statuses[array_rand($statuses)];
            $terminationDate = in_array($status, ['resigned', 'inactive']) ? Carbon::parse($hireDate)->addYears(rand(1, 3))->toDateString() : null;

            $nationalId = '1' . str_pad((string)rand(0, 999999999), 9, '0', STR_PAD_LEFT);

            $empId = DB::table('employees')->insertGetId([
                'employee_number' => 'EMP-' . str_pad((string)$counter++, 4, '0', STR_PAD_LEFT),
                'first_name'      => $firstName,
                'last_name'       => $lastName,
                'national_id'     => $nationalId,
                'gender'          => $gender,
                'date_of_birth'   => $dob,
                'hire_date'       => $hireDate,
                'termination_date'=> $terminationDate,
                'status'          => $status,
                'position_id'     => $position->id,
                'department_id'   => $position->department_id,
                'branch_id'       => $branchId,
                'manager_id'      => null, // updated later
                'created_at'      => $now,
                'updated_at'      => $now,
            ]);

            // Profile
            DB::table('employee_profiles')->insert([
                'employee_id'             => $empId,
                'phone'                   => '05' . rand(10000000, 99999999),
                'personal_email'          => strtolower($empId . '@gmail.com'),
                'address'                 => 'شارع ' . rand(1, 100) . '، حي ' . ['الروضة','النزهة','السلامة','المروج','الورود'][rand(0,4)],
                'city'                    => $cities[array_rand($cities)],
                'nationality'             => rand(0, 9) < 8 ? 'سعودي' : 'مقيم',
                'marital_status'          => ['single','married','married','married','divorced'][rand(0,4)],
                'education_level'         => ['bachelor','bachelor','bachelor','master','diploma','high_school'][rand(0,5)],
                'military_status'         => $gender === 'male' ? ['completed','exempt'][rand(0,1)] : 'not_applicable',
                'emergency_contact_name'  => $maleNames[array_rand($maleNames)] . ' ' . $lastName,
                'emergency_contact_phone' => '05' . rand(10000000, 99999999),
                'created_at'              => $now,
                'updated_at'              => $now,
            ]);

            // Contract
            DB::table('employee_contracts')->insert([
                'employee_id'   => $empId,
                'contract_type' => ['permanent','permanent','permanent','temporary'][rand(0,3)],
                'start_date'    => $hireDate,
                'end_date'      => null,
                'basic_salary'  => $basicSalary,
                'is_current'    => 1,
                'notes'         => null,
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            // Assign core salary components (housing + transport + social insurance)
            $housingId = DB::table('salary_components')->where('name', 'بدل السكن')->value('id');
            $transportId = DB::table('salary_components')->where('name', 'بدل المواصلات')->value('id');

            $comps = [
                ['employee_id' => $empId, 'salary_component_id' => $housingId, 'amount' => null, 'effective_from' => $hireDate, 'effective_to' => null, 'created_at' => $now, 'updated_at' => $now],
                ['employee_id' => $empId, 'salary_component_id' => $transportId, 'amount' => null, 'effective_from' => $hireDate, 'effective_to' => null, 'created_at' => $now, 'updated_at' => $now],
                ['employee_id' => $empId, 'salary_component_id' => $deductionId, 'amount' => null, 'effective_from' => $hireDate, 'effective_to' => null, 'created_at' => $now, 'updated_at' => $now],
            ];
            DB::table('employee_salary_components')->insert($comps);

            // Assign morning shift
            if ($shiftId) {
                DB::table('employee_shifts')->insert([
                    'employee_id'   => $empId,
                    'shift_id'      => $shiftId,
                    'effective_from'=> $hireDate,
                    'effective_to'  => null,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }

            // Leave balances (current year)
            $currentYear = date('Y');
            foreach ($leaveTypes as $lt) {
                if ($lt->applicable_gender !== 'all' && $lt->applicable_gender !== $gender) continue;
                DB::table('leave_balances')->insert([
                    'employee_id'    => $empId,
                    'leave_type_id'  => $lt->id,
                    'year'           => $currentYear,
                    'total_days'     => $lt->days_per_year,
                    'used_days'      => 0,
                    'remaining_days' => $lt->days_per_year,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
            }

            $employeeIds[] = $empId;
        }

        // Assign managers: set manager_id for ~180 employees (not top 20)
        $managers = array_slice($employeeIds, 0, 20);
        foreach (array_slice($employeeIds, 20) as $empId) {
            DB::table('employees')->where('id', $empId)->update(['manager_id' => $managers[array_rand($managers)]]);
        }

        // Update branch managers
        $branchIds = DB::table('branches')->pluck('id')->toArray();
        foreach ($branchIds as $bid) {
            $mgr = DB::table('employees')->where('branch_id', $bid)->where('status', 'active')->inRandomOrder()->value('id');
            if ($mgr) DB::table('branches')->where('id', $bid)->update(['manager_id' => $mgr]);
        }
    }
}
