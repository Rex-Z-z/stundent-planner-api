<?php

namespace Database\Seeders;

use App\Models\ReminderSetting;
use App\Models\Schedule;
use App\Models\ScheduleType;
use App\Models\Subject;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Default Schedule Types
        $lecture = ScheduleType::firstOrCreate(
            ['name' => 'Lecture'],
            ['color_hex' => '#3B82F6', 'is_default' => true]
        );
        $quiz = ScheduleType::firstOrCreate(
            ['name' => 'Quiz'],
            ['color_hex' => '#EF4444', 'is_default' => true]
        );
        $study = ScheduleType::firstOrCreate(
            ['name' => 'Study Session'],
            ['color_hex' => '#10B981', 'is_default' => true]
        );

        // 2. Default Reminder Settings
        ReminderSetting::firstOrCreate(['id' => 1], [
            'default_task_reminder_minutes' => 60,
            'default_schedule_reminder_minutes' => 45,
            'task_reminder_enabled' => true,
            'schedule_reminder_enabled' => true,
            'daily_morning_summary_enabled' => true,
            'study_streak_milestones_enabled' => true,
        ]);

        // 3. Sample Subjects
        $mobileDev = Subject::firstOrCreate(
            ['name' => 'Mobile App Development'],
            ['course_code' => 'JM-1', 'color_hex' => '#3B82F6']
        );
        $ai = Subject::firstOrCreate(
            ['name' => 'Artificial Intelligence'],
            ['course_code' => 'AI-401', 'color_hex' => '#8B5CF6']
        );
        $se = Subject::firstOrCreate(
            ['name' => 'Software Engineering'],
            ['course_code' => 'SE-402', 'color_hex' => '#10B981']
        );
        $db = Subject::firstOrCreate(
            ['name' => 'Database Systems'],
            ['course_code' => 'DB-301', 'color_hex' => '#F59E0B']
        );

        // 4. Sample Tasks
        $tasks = [
            [
                'subject_id' => $mobileDev->id,
                'title' => 'Connect Flutter UI to Laravel API',
                'deadline' => Carbon::now()->addDays(2)->setTime(23, 59),
                'priority' => 'high',
                'reminder_enabled' => true,
                'note' => 'Test endpoints with http package on emulator.',
                'is_completed' => false,
                'completed_at' => null,
            ],
            [
                'subject_id' => $mobileDev->id,
                'title' => 'Design StudyMate Create Task Screen',
                'deadline' => Carbon::now()->subDay()->setTime(17, 0),
                'priority' => 'medium',
                'reminder_enabled' => true,
                'note' => 'Include date/time picker and priority selector.',
                'is_completed' => true,
                'completed_at' => Carbon::now()->subDay()->setTime(15, 30),
            ],
            [
                'subject_id' => $ai->id,
                'title' => 'Prepare Model Evaluation Slides',
                'deadline' => Carbon::now()->addDays(4)->setTime(18, 0),
                'priority' => 'high',
                'reminder_enabled' => true,
                'note' => 'Add precision, recall, and mAP metrics.',
                'is_completed' => false,
                'completed_at' => null,
            ],
            [
                'subject_id' => $se->id,
                'title' => 'Write System Architecture Document',
                'deadline' => Carbon::now()->addDays(6)->setTime(12, 0),
                'priority' => 'low',
                'reminder_enabled' => false,
                'note' => 'Include ERD and REST endpoint summary.',
                'is_completed' => false,
                'completed_at' => null,
            ],
            [
                'subject_id' => $db->id,
                'title' => 'Normalize Student Planner Schema',
                'deadline' => Carbon::now()->subDays(2)->setTime(20, 0),
                'priority' => 'medium',
                'reminder_enabled' => true,
                'note' => 'Verify foreign key constraints.',
                'is_completed' => true,
                'completed_at' => Carbon::now()->subDays(2)->setTime(18, 15),
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }

        // 5. Sample Schedules (One-time & Recurring Weekly)
        $schedules = [
            [
                'schedule_type_id' => $lecture->id,
                'subject_id' => $mobileDev->id,
                'title' => 'Flutter & REST API Lecture',
                'schedule_date' => Carbon::now()->addDay()->toDateString(),
                'start_date' => Carbon::now()->startOfMonth()->toDateString(),
                'end_date' => Carbon::now()->addMonths(2)->toDateString(),
                'start_time' => '08:00',
                'end_time' => '10:00',
                'repeat_weekly' => true,
                'reminder_enabled' => true,
                'is_completed' => false,
                'note' => 'Room 302',
            ],
            [
                'schedule_type_id' => $study->id,
                'subject_id' => $ai->id,
                'title' => 'AI Dataset Review Session',
                'schedule_date' => Carbon::now()->toDateString(),
                'start_date' => null,
                'end_date' => null,
                'start_time' => '14:00',
                'end_time' => '16:00',
                'repeat_weekly' => false,
                'reminder_enabled' => true,
                'is_completed' => false,
                'note' => 'Review validation results in the library.',
            ],
            [
                'schedule_type_id' => $quiz->id,
                'subject_id' => $db->id,
                'title' => 'SQL Joins & Indexing Quiz',
                'schedule_date' => Carbon::now()->addDays(3)->toDateString(),
                'start_date' => null,
                'end_date' => null,
                'start_time' => '10:30',
                'end_time' => '11:30',
                'repeat_weekly' => false,
                'reminder_enabled' => true,
                'is_completed' => false,
                'note' => 'Chapters 4–6.',
            ],
            [
                'schedule_type_id' => $study->id,
                'subject_id' => $se->id,
                'title' => 'Weekly Group Project Sync',
                'schedule_date' => Carbon::now()->addDays(2)->toDateString(),
                'start_date' => Carbon::now()->toDateString(),
                'end_date' => Carbon::now()->addMonth()->toDateString(),
                'start_time' => '19:00',
                'end_time' => '20:30',
                'repeat_weekly' => true,
                'reminder_enabled' => true,
                'is_completed' => false,
                'note' => 'Online meeting via Google Meet.',
            ],
        ];

        foreach ($schedules as $schedule) {
            Schedule::create($schedule);
        }
    }
}