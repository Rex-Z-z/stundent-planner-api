<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderSetting extends Model
{
    protected $fillable = [
        'default_task_reminder_minutes',
        'default_schedule_reminder_minutes',
        'task_reminder_enabled',
        'schedule_reminder_enabled',
        'daily_morning_summary_enabled',
        'study_streak_milestones_enabled',
    ];

    protected $casts = [
        'task_reminder_enabled' => 'boolean',
        'schedule_reminder_enabled' => 'boolean',
        'daily_morning_summary_enabled' => 'boolean',
        'study_streak_milestones_enabled' => 'boolean',
    ];
}
