<?php

namespace App\Services;

use App\Models\ScheduleType;

class ScheduleTypeService
{
    public function list()
    {
        return ScheduleType::withCount('schedules')
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();
    }

    public function find(int $id): ScheduleType
    {
        return ScheduleType::findOrFail($id);
    }

    public function create(array $data): ScheduleType
    {
        $data['is_default'] = false;

        return ScheduleType::create($data);
    }

    public function update(int $id, array $data): ScheduleType
    {
        $type = ScheduleType::findOrFail($id);
        $type->update($data);

        return $type->fresh();
    }

    public function delete(int $id): void
    {
        $type = ScheduleType::findOrFail($id);
        $type->delete();
    }
}