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
        Schema::create('program_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');                         // اسم الملف الظاهر بالجدول
            $table->string('file_path');                     // مسار الملف المخزّن في storage للتحميل
            // $table->string('file_type', 20);                 // نوع الملف (PDF, DOC, DOCX)
            $table->enum('category', ['guidelines', 'training_programs', 'regulations_charters',]);
            // $table->string('uploaded_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_documents');
    }
};
