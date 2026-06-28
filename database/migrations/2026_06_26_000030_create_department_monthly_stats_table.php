<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('department_monthly_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->tinyInteger('month');
            $table->year('year');
            $table->smallInteger('headcount')->default(0);
            $table->smallInteger('new_hires')->default(0);
            $table->smallInteger('resignations')->default(0);
            $table->decimal('turnover_rate', 5, 2)->default(0);
            $table->decimal('avg_salary', 10, 2)->default(0);
            $table->decimal('total_payroll', 14, 2)->default(0);
            $table->decimal('absent_rate', 5, 2)->default(0);
            $table->decimal('avg_kpi_score', 5, 2)->nullable();
            $table->timestamps();
            $table->unique(['department_id', 'month', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('department_monthly_stats');
    }
};
