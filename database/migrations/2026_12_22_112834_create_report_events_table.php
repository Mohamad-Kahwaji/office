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
        Schema::create('report_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monthly_report_id')
                ->constrained('monthly_reports')
                ->cascadeOnDelete();
            $table->enum('type', ['activity', 'meeting']);    // activity = نشاط/فعالية | meeting = اجتماع/ورشة
            $table->string('title');                          // اسم النشاط أو الاجتماع
            $table->date('event_date')->nullable();           // التاريخ
            $table->string('target_audience')->nullable();    // الفئة المستهدفة
            $table->string('expected_output')->nullable();    // المخرج المتوقع
            $table->string('location')->nullable();           // مكان الإقامة
            $table->unsignedInteger('attendees_count')->nullable(); // عدد الحضور
            $table->text('notes')->nullable();                // الملاحظات
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_events');
    }
};
