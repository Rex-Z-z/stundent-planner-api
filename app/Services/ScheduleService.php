<?php

namespace App\Services;

use App\Models\Schedule;
use Carbon\Carbon;

class ScheduleService
{
    public function list(array $filters = [])
{
    return Schedule::with('scheduleType')
        ->when(!empty($filters['schedule_type_id']), fn ($q) => $q->where('schedule_type_id', $filters['schedule_type_id']))
        ->when(!empty($filters['date']), fn ($q) => $q->where('schedule_date', $filters['date']))
        ->when(isset($filters['repeat_weekly']) && $filters['repeat_weekly'] !== '', fn ($q) => $q->where('repeat_weekly', filter_var($filters['repeat_weekly'], FILTER_VALIDATE_BOOLEAN)))
        ->orderBy('schedule_date')
        ->orderBy('start_time')
        ->get();
}

    public function find(int $id): Schedule
    {
        return Schedule::with('scheduleType')->findOrFail($id);
    }

    public function create(array $data): Schedule
    {
        $data = $this->normalizeRepeatDays($data);

        return Schedule::create($data)->load('scheduleType');
    }

    public function update(int $id, array $data): Schedule
    {
        $schedule = Schedule::findOrFail($id);
        $data = $this->normalizeRepeatDays($data);
        $schedule->update($data);

        return $schedule->fresh('scheduleType');
    }

    public function delete(int $id): void
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();
    }

    private function normalizeRepeatDays(array $data): array
    {
        if (!empty($data['repeat_weekly'])) {
            if (empty($data['repeat_days'])) {
                $baseDate = $data['start_date'] ?? $data['schedule_date'] ?? now();
                $data['repeat_days'] = [strtolower(Carbon::parse($baseDate)->format('D'))]; // e.g., ["sat"]
            } else {
                // Remove duplicates and keep lowercase
                $data['repeat_days'] = array_values(array_unique(array_map('strtolower', $data['repeat_days'])));
            }
        } else {
            $data['repeat_days'] = null;
        }

        return $data;
    }
}