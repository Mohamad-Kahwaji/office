<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('monthly_reports', function (Blueprint $table) {
            $table->id();
            $table->string('department_name')->default('دائرة التنمية الثقافية - حمص');
            $table->string('report_period');                  // مثل: 2026-12 أو كانون الأول 2026
            $table->string('prepared_by')->nullable();        // معد التقرير
            $table->string('submitted_to')->nullable();       // الجهة المقدم إليها التقرير
            $table->text('overall_progress')->nullable();     // حالة التقدم العام (يكتبها AI أو يدوياً)
            $table->string('director_name')->nullable();      // اسم مدير الدائرة للتوقيع
            $table->enum('generation_type', ['manual', 'scheduled'])->default('manual');
            $table->enum('status', ['draft', 'approved'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_reports');
    }
};
