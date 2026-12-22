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
        Schema::create('reminder_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('default_task_reminder_minutes')->default(60);     // 60, 1440 (24h), 2880 (2d)
            $table->unsignedInteger('default_schedule_reminder_minutes')->default(45); // 15, 45, 60
            $table->boolean('task_reminder_enabled')->default(true);
            $table->boolean('schedule_reminder_enabled')->default(true);
            $table->boolean('daily_morning_summary_enabled')->default(true);
            $table->boolean('study_streak_milestones_enabled')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminder_settings');
    }
};
