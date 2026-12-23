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
        Schema::create('report_challenges', function (Blueprint $table) {
            Schema::create('report_challenges', function (Blueprint $table) {
                $table->id();
                $table->foreignId('monthly_report_id')
                    ->constrained('monthly_reports')
                    ->cascadeOnDelete();
                $table->string('challenge');                      // التحدي / المعوق
                $table->string('category')->nullable();           // تصنيفه
                $table->enum('impact_level', ['high', 'medium', 'low'])->default('medium'); // درجة تأثيره
                $table->text('causes')->nullable();               // أسباب ظهور التحدي
                $table->text('expected_impact')->nullable();      // الأثر المتوقع في حال عدم المعالجة
                $table->string('responsible_entity')->nullable(); // جهة المعالجة
                $table->string('current_status')->nullable();     // الوضع الحالي
                $table->text('proposed_solutions')->nullable();   // اقتراحات المعالجة
                $table->timestamps();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_challenges');
    }
};
