<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Task;
use Carbon\Carbon;

class DashboardService
{
    public function getOverview(): array
    {
        $now = Carbon::now();
        $cutoff = $now->copy()->addDays(7)->endOfDay();

        // 1. Task Statistics
        $totalTasks = Task::count();
        $completedTasks = Task::where('is_completed', true)->count();
        $pendingTasks = $totalTasks - $completedTasks;
        $completionRate = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100, 1)
            : 0.0;

        // 2. Study Statistics (current week)
        $weekStart = $now->copy()->startOfWeek();
        $weekEnd = $now->copy()->endOfWeek();

        $studySessions = Schedule::whereHas('scheduleType', fn ($q) => $q->where('name', 'Study Session'))
            ->get()
            ->filter(function ($session) use ($weekStart, $weekEnd) {
                if (!$session->repeat_weekly) {
                    return $session->schedule_date
                        && $session->schedule_date->betweenIncluded($weekStart, $weekEnd);
                }

                if ($session->start_date && $session->start_date->gt($weekEnd)) {
                    return false;
                }

                if ($session->end_date && $session->end_date->lt($weekStart)) {
                    return false;
                }

                return true;
            });

        $weeklyStudyMinutes = $studySessions->sum(function ($session) {
            $perSession = Carbon::parse($session->start_time)->diffInMinutes(Carbon::parse($session->end_time));

            if ($session->repeat_weekly && !empty($session->repeat_days)) {
                return $perSession * count($session->repeat_days);
            }

            return $perSession;
        });

        // 3. Subject Progress
        $subjectProgress = Subject::withCount([
            'tasks',
            'tasks as completed_tasks_count' => fn ($q) => $q->where('is_completed', true),
        ])->get()->map(fn ($subject) => [
            'subject_id' => $subject->id,
            'name' => $subject->name,
            'color_hex' => $subject->color_hex,
            'total_tasks' => $subject->tasks_count,
            'completed_tasks' => $subject->completed_tasks_count,
            'progress_percentage' => $subject->tasks_count > 0
                ? round(($subject->completed_tasks_count / $subject->tasks_count) * 100, 1)
                : 0.0,
        ]);

        // 4. Upcoming Activities (next 7 days, sorted soonest first)
        $upcomingTasks = Task::with('subject')
            ->where('is_completed', false)
            ->whereBetween('deadline', [$now, $cutoff])
            ->orderBy('deadline')
            ->get();

        $upcomingSchedules = Schedule::with('scheduleType')
            ->where('is_completed', false)
            ->get()
            ->map(function ($schedule) use ($now, $cutoff) {
                $nextAt = $this->resolveNextScheduleDateTime($schedule, $now, $cutoff);

                if (!$nextAt) {
                    return null;
                }

                $schedule->next_occurrence_at = $nextAt->toIso8601String();

                return $schedule;
            })
            ->filter()
            ->sortBy('next_occurrence_at')
            ->values();

        return [
            'task_stats' => [
                'total' => $totalTasks,
                'completed' => $completedTasks,
                'pending' => $pendingTasks,
                'completion_rate' => $completionRate,
            ],
            'study_stats' => [
                'weekly_study_hours' => round($weeklyStudyMinutes / 60, 1),
                'weekly_study_sessions' => $studySessions->count(),
            ],
            'subject_progress' => $subjectProgress,
            'upcoming' => [
                'tasks' => $upcomingTasks,
                'schedules' => $upcomingSchedules,
            ],
        ];
    }

    private function resolveNextScheduleDateTime(Schedule $schedule, Carbon $now, Carbon $cutoff): ?Carbon
    {
        if (!$schedule->repeat_weekly) {
            if (!$schedule->schedule_date) {
                return null;
            }

            $occurrence = Carbon::parse($schedule->schedule_date->format('Y-m-d') . ' ' . $schedule->start_time);

            return ($occurrence->gte($now) && $occurrence->lte($cutoff)) ? $occurrence : null;
        }

        $days = $schedule->repeat_days;
        if (empty($days)) {
            $baseDate = $schedule->start_date ?? $schedule->schedule_date ?? $now;
            $days = [strtolower($baseDate->format('D'))];
        }

        for ($i = 0; $i <= 7; $i++) {
            $candidate = Carbon::parse($now->copy()->addDays($i)->format('Y-m-d') . ' ' . $schedule->start_time);
            $dayCode = strtolower($candidate->format('D'));

            if (!in_array($dayCode, $days, true) || $candidate->lt($now) || $candidate->gt($cutoff)) {
                continue;
            }

            if ($schedule->start_date && $candidate->lt($schedule->start_date->copy()->startOfDay())) {
                continue;
            }

            if ($schedule->end_date && $candidate->gt($schedule->end_date->copy()->endOfDay())) {
                return null;
            }

            return $candidate;
        }

        return null;
    }
}