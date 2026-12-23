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
        Schema::create('report_priorities', function (Blueprint $table) {
            Schema::create('report_priorities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('monthly_report_id')
                    ->constrained('monthly_reports')
                    ->cascadeOnDelete();
                $table->string('title');                          // المهمة
                $table->enum('priority', ['urgent', 'important', 'medium'])->default('important'); // عاجل - هام - متوسط
                $table->date('start_date')->nullable();           // تاريخ البدء
                $table->date('end_date')->nullable();             // تاريخ الانتهاء
                $table->string('assignee')->nullable();           // مسؤول التنفيذ
                $table->string('expected_output')->nullable();    // المخرج المتوقع
                $table->unsignedTinyInteger('progress')->default(0); // نسبة الإنجاز (0-100)
                $table->string('supporting_entities')->nullable(); // جهات مساندة
                $table->timestamps();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_priorities');
    }
};
