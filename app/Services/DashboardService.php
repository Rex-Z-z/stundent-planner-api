<?php

namespace App\Services;

use App\Models\Task;
use App\Models\Subject;
use App\Models\Schedule;
use Carbon\Carbon;

class DashboardService
{
    public function getOverview(): array
    {
        // 1. Task Statistics
        $totalTasks = Task::count();
        $completedTasks = Task::where('is_completed', true)->count();
        $pendingTasks = $totalTasks - $completedTasks;
        $completionRate = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100, 1)
            : 0.0;

        // 2. Study Statistics (current week)
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        $studySessions = Schedule::whereHas('scheduleType', fn ($q) => $q->where('name', 'Study Session'))
            ->where(function ($q) use ($weekStart, $weekEnd) {
                $q->whereBetween('schedule_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
                  ->orWhere('repeat_weekly', true);
            })->get();

        $weeklyStudyMinutes = $studySessions->sum(function ($s) {
            return Carbon::parse($s->start_time)->diffInMinutes(Carbon::parse($s->end_time));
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

        // 4. Upcoming Activities (next 7 days)
        $upcomingTasks = Task::with('subject')
            ->where('is_completed', false)
            ->whereBetween('deadline', [now(), now()->addDays(7)])
            ->orderBy('deadline')
            ->get();

        $upcomingSchedules = Schedule::with(['scheduleType', 'subject'])
            ->where(function ($q) {
                $q->whereBetween('schedule_date', [today(), today()->addDays(7)])
                  ->orWhere('repeat_weekly', true);
            })
            ->orderBy('start_time')
            ->get();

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
}