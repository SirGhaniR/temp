<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('timeline_steps', function (Blueprint $table) {
            $table->text('intro_text')->nullable();
            $table->string('beginner_title')->nullable();
            $table->text('beginner_text')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('timeline_steps', function (Blueprint $table) {
            $table->dropColumn([
                'intro_text',
                'beginner_title',
                'beginner_text',
            ]);
        });
    }
};
