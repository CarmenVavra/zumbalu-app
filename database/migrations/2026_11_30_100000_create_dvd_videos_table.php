<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dvd_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->string('dvd_label', 80);
            $table->text('description')->nullable();
            $table->string('difficulty', 16)->default('medium');
            $table->unsignedSmallInteger('estimated_minutes')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'difficulty']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dvd_videos');
    }
};
