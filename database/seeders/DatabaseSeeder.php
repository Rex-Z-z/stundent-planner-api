<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ScheduleType;
use App\Models\ReminderSetting;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $defaults = [
            ['name' => 'Lecture', 'color_hex' => '#3B82F6', 'is_default' => true],
            ['name' => 'Quiz', 'color_hex' => '#EF4444', 'is_default' => true],
            ['name' => 'Study Session', 'color_hex' => '#10B981', 'is_default' => true],
        ];

        foreach ($defaults as $type) {
            ScheduleType::firstOrCreate(['name' => $type['name']], $type);
        }

        ReminderSetting::firstOrCreate(['id' => 1], [
            'default_task_reminder_minutes' => 60,
            'default_schedule_reminder_minutes' => 45,
            'task_reminder_enabled' => true,
            'schedule_reminder_enabled' => true,
            'daily_morning_summary_enabled' => true,
            'study_streak_milestones_enabled' => true,
        ]);
    }
}
