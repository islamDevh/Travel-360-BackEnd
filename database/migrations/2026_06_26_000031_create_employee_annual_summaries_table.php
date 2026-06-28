<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_annual_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->year('year');
            $table->decimal('total_salary_paid', 14, 2)->default(0);
            $table->decimal('total_allowances', 12, 2)->default(0);
            $table->decimal('total_deductions', 12, 2)->default(0);
            $table->smallInteger('leave_days_used')->default(0);
            $table->smallInteger('absent_days')->default(0);
            $table->decimal('overtime_hours', 8, 2)->default(0);
            $table->decimal('avg_kpi_score', 5, 2)->nullable();
            $table->enum('performance_grade', ['A', 'B', 'C', 'D', 'F'])->nullable();
            $table->tinyInteger('trainings_completed')->default(0);
            $table->tinyInteger('warnings_count')->default(0);
            $table->tinyInteger('rewards_count')->default(0);
            $table->timestamps();
            $table->unique(['employee_id', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_annual_summaries');
    }
};
