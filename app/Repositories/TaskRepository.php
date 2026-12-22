<?php

namespace App\Repositories;

use App\Models\Task;

class TaskRepository
{
    public function all(array $filters = [])
    {
        return Task::with('subject')
            ->when(isset($filters['subject_id']), fn ($q) => $q->where('subject_id', $filters['subject_id']))
            ->when(isset($filters['is_completed']), fn ($q) => $q->where('is_completed', filter_var($filters['is_completed'], FILTER_VALIDATE_BOOLEAN)))
            ->when(isset($filters['priority']), fn ($q) => $q->where('priority', $filters['priority']))
            ->orderBy('deadline')
            ->get();
    }

    public function find(int $id): Task
    {
        return Task::with('subject')->findOrFail($id);
    }

    public function create(array $data): Task
    {
        return Task::create($data)->load('subject');
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task->fresh('subject');
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }
}