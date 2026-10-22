<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('curriculum_grades', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('order');
            $table->string('title');
            $table->text('intro')->nullable();
            $table->timestamps();
        });

        Schema::create('curriculum_semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_id')->constrained('curriculum_grades')->cascadeOnDelete();
            $table->unsignedTinyInteger('order');
            $table->string('title');
            $table->timestamps();

            $table->index(['grade_id', 'order']);
        });

        Schema::create('curriculum_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->constrained('curriculum_semesters')->cascadeOnDelete();
            $table->unsignedInteger('order');
            $table->string('title');
            $table->text('description');
            $table->text('goal');
            $table->timestamps();

            $table->index(['semester_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_modules');
        Schema::dropIfExists('curriculum_semesters');
        Schema::dropIfExists('curriculum_grades');
    }
};
