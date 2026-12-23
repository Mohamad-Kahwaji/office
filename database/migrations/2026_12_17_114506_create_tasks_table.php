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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');                                  // اسم المهمة
            $table->text('description')->nullable();                  // تفاصيل عنها
            $table->morphs('assignee');                               // الشخص الموجهة له (Admin أو User)
            $table->unsignedBigInteger('created_by')->nullable();     // معرّف الـ SuperAdmin المنشئ

            // الأولوية: مستعجل | أولوية أولى | ثانية | ثالثة
            $table->enum('priority', ['urgent', 'first', 'second', 'third'])->default('second');

            // الحالة: معلق | قيد التنفيذ | اكتمل | مرفوض
            $table->enum('status', ['pending', 'in_progress', 'completed', 'rejected'])->default('pending');

            $table->text('rejection_note')->nullable();               // ملاحظة الرفض (إجبارية عند اختيار مرفوض)
            $table->timestamp('started_at')->nullable();              // تاريخ ووقت البدء التلقائي (قيد التنفيذ)
            $table->timestamp('completed_at')->nullable();            // تاريخ ووقت الاكتمال التلقائي (اكتمل)
            $table->unsignedInteger('duration_seconds')->nullable();  // مدة التنفيذ المحسوبة تلقائياً بالثواني
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
