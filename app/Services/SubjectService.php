<?php

namespace App\Services;

use App\Models\Subject;

class SubjectService
{
    public function list()
    {
        return Subject::withCount(['tasks', 'schedules'])
            ->orderBy('name')
            ->get();
    }

    public function find(int $id): Subject
    {
        return Subject::withCount(['tasks', 'schedules'])->findOrFail($id);
    }

    public function create(array $data): Subject
    {
        return Subject::create($data);
    }

    public function update(int $id, array $data): Subject
    {
        $subject = Subject::findOrFail($id);
        $subject->update($data);

        return $subject->fresh();
    }

    public function delete(int $id): void
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();
    }
}