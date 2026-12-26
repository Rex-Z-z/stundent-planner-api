<?php

namespace App\Services;

use App\Models\Schedule;

class ScheduleService
{
    public function list(array $filters = [])
    {
        return Schedule::with(['scheduleType', 'subject'])
            ->when(isset($filters['schedule_type_id']), fn ($q) => $q->where('schedule_type_id', $filters['schedule_type_id']))
            ->when(isset($filters['subject_id']), fn ($q) => $q->where('subject_id', $filters['subject_id']))
            ->when(isset($filters['date']), fn ($q) => $q->where('schedule_date', $filters['date']))
            ->when(isset($filters['repeat_weekly']), fn ($q) => $q->where('repeat_weekly', filter_var($filters['repeat_weekly'], FILTER_VALIDATE_BOOLEAN)))
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();
    }

    public function find(int $id): Schedule
    {
        return Schedule::with(['scheduleType', 'subject'])->findOrFail($id);
    }

    public function create(array $data): Schedule
    {
        return Schedule::create($data)->load(['scheduleType', 'subject']);
    }

    public function update(int $id, array $data): Schedule
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->update($data);

        return $schedule->fresh(['scheduleType', 'subject']);
    }

    public function delete(int $id): void
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();
    }
}