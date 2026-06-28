<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->unsignedBigInteger('reviewer_id')->nullable();
            $table->foreign('reviewer_id')->references('id')->on('employees')->nullOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->decimal('overall_score', 5, 2)->default(0);
            $table->enum('grade', ['A', 'B', 'C', 'D', 'F'])->nullable();
            $table->enum('status', ['draft', 'submitted', 'approved'])->default('draft');
            $table->text('comments')->nullable();
            $table->timestamps();
            $table->index(['employee_id', 'status']);
            $table->index(['period_start', 'period_end']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
    }
};
