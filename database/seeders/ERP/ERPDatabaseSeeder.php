<?php

namespace Database\Seeders\ERP;

use Illuminate\Database\Seeder;

class ERPDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BranchSeeder::class,
            DepartmentSeeder::class,
            PositionSeeder::class,
            SalaryComponentSeeder::class,
            ShiftSeeder::class,
            LeaveTypeSeeder::class,
            HolidaySeeder::class,
            AssetCategorySeeder::class,
            TrainingProviderSeeder::class,
            KpiSeeder::class,
            EmployeeSeeder::class,
            PayrollSeeder::class,
            AttendanceSeeder::class,
            LeaveSeeder::class,
            PerformanceSeeder::class,
            TrainingSeeder::class,
            AssetSeeder::class,
            DisciplinarySeeder::class,
            StatisticsSeeder::class,
        ]);
    }
}
