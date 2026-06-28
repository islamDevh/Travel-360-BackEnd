<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_kpi_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('review_id')->constrained('performance_reviews')->cascadeOnDelete();
            $table->foreignId('kpi_id')->constrained('kpis');
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->decimal('target', 10, 2)->default(0);
            $table->decimal('actual', 10, 2)->default(0);
            $table->decimal('score', 5, 2)->default(0);
            $table->timestamps();
            $table->unique(['review_id', 'kpi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_kpi_scores');
    }
};
