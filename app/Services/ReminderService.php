<?php

namespace App\Services;

use App\Models\ReminderSetting;
use App\Models\Schedule;
use App\Models\Task;
use Carbon\Carbon;

class ReminderService
{
    public function getSettings(): ReminderSetting
    {
        return ReminderSetting::firstOrCreate(
            ['id' => 1],
            [
                'default_task_reminder_minutes' => 60,
                'default_schedule_reminder_minutes' => 45,
                'task_reminder_enabled' => true,
                'schedule_reminder_enabled' => true,
                'daily_morning_summary_enabled' => true,
                'study_streak_milestones_enabled' => true,
            ]
        );
    }

    public function updateSettings(array $data): ReminderSetting
    {
        $settings = $this->getSettings();
        $settings->update($data);

        return $settings->fresh();
    }

    public function getUpcomingReminders(): array
    {
        $settings = $this->getSettings();
        $now = Carbon::now();
        $taskReminders = [];
        $scheduleReminders = [];

        if ($settings->task_reminder_enabled) {
            $tasks = Task::with('subject')
                ->where('is_completed', false)
                ->where('reminder_enabled', true)
                ->orderBy('deadline')
                ->get();

            foreach ($tasks as $task) {
                $notifyAt = $task->deadline->copy()->subMinutes($settings->default_task_reminder_minutes);

                $taskReminders[] = [
                    'type' => 'task',
                    'id' => $task->id,
                    'title' => $task->title,
                    'subject' => $task->subject?->name,
                    'deadline' => $task->deadline->toIso8601String(),
                    'notify_at' => $notifyAt->toIso8601String(),
                    'is_overdue' => $task->deadline->isPast(),
                ];
            }
        }

        if ($settings->schedule_reminder_enabled) {
            $schedules = Schedule::with(['scheduleType', 'subject'])
                ->where('reminder_enabled', true)
                ->where('is_completed', false)
                ->get();

            foreach ($schedules as $schedule) {
                $nextStart = $this->resolveNextOccurrence($schedule, $now);

                if (!$nextStart) {
                    continue;
                }

                $notifyAt = $nextStart->copy()->subMinutes($settings->default_schedule_reminder_minutes);

                if ($notifyAt->isFuture() || $nextStart->isFuture()) {
                    $scheduleReminders[] = [
                        'type' => 'schedule',
                        'id' => $schedule->id,
                        'title' => $schedule->title,
                        'schedule_type' => $schedule->scheduleType?->name,
                        'subject' => $schedule->subject?->name,
                        'starts_at' => $nextStart->toIso8601String(),
                        'notify_at' => $notifyAt->toIso8601String(),
                        'repeat_weekly' => $schedule->repeat_weekly,
                    ];
                }
            }
        }

        return [
            'settings' => [
                'default_task_reminder_minutes' => $settings->default_task_reminder_minutes,
                'default_schedule_reminder_minutes' => $settings->default_schedule_reminder_minutes,
            ],
            'tasks' => $taskReminders,
            'schedules' => $scheduleReminders,
        ];
    }

    private function resolveNextOccurrence(Schedule $schedule, Carbon $now): ?Carbon
    {
        if (!$schedule->repeat_weekly) {
            if (!$schedule->schedule_date) {
                return null;
            }

            $occurrence = Carbon::parse($schedule->schedule_date->format('Y-m-d') . ' ' . $schedule->start_time);

            return $occurrence->isFuture() ? $occurrence : null;
        }

        $baseDate = $schedule->start_date ?? $schedule->schedule_date;
        if (!$baseDate) {
            return null;
        }

        $candidate = Carbon::parse($now->format('Y-m-d') . ' ' . $schedule->start_time);

        while ($candidate->dayOfWeek !== $baseDate->dayOfWeek || $candidate->isPast()) {
            $candidate->addDay();
        }

        if ($schedule->start_date && $candidate->lt($schedule->start_date->copy()->startOfDay())) {
            $candidate = Carbon::parse($schedule->start_date->format('Y-m-d') . ' ' . $schedule->start_time);
        }

        if ($schedule->end_date && $candidate->gt($schedule->end_date->copy()->endOfDay())) {
            return null;
        }

        return $candidate;
    }
}