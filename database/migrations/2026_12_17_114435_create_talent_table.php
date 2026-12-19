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
        Schema::create('talent', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->foreignId('qualification_id')
                ->nullable()
                ->constrained('qualifications')
                ->nullOnDelete();
            $table->foreignId('specialization_id')
                ->nullable()
                ->constrained('specialization')
                ->nullOnDelete();;
            $table->unsignedTinyInteger('experience_years')->default(0);
            $table->foreignId('skills_id')
                ->nullable()
                ->constrained('skills')
                ->nullOnDelete();;
            $table->foreignId('directorate_id')
                ->nullable()
                ->constrained('directorate')
                ->nullOnDelete();;
            $table->enum('status', ['new', 'reject', 'accept', 'under_review'])->default('new');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talent');
    }
};
