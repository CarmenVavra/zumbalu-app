<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workout_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('dvd_video_id')->nullable()->constrained()->nullOnDelete();
            // Snapshot so the history stays readable even if a video is removed.
            $table->string('video_title', 120)->nullable();
            $table->string('status', 16)->default('running');
            $table->dateTime('started_at');
            $table->dateTime('resumed_at')->nullable();
            $table->dateTime('paused_at')->nullable();
            $table->dateTime('ended_at')->nullable();
            $table->unsignedInteger('active_seconds')->default(0);
            $table->unsignedInteger('paused_seconds')->default(0);
            $table->unsignedSmallInteger('target_minutes')->nullable();
            $table->string('mood_before', 16)->nullable();
            $table->unsignedTinyInteger('mood_after')->nullable();
            $table->unsignedInteger('points_awarded')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['user_id', 'ended_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workout_sessions');
    }
};
