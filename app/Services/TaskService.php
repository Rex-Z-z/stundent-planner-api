<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepository;

class TaskService
{
    public function __construct(protected TaskRepository $tasks) {}

    public function list(array $filters = [])
    {
        return $this->tasks->all($filters);
    }

    public function create(array $data): Task
    {
        if (!empty($data['is_completed'])) {
            $data['completed_at'] = now();
        }
        return $this->tasks->create($data);
    }

    public function update(int $id, array $data): Task
    {
        $task = $this->tasks->find($id);

        if (array_key_exists('is_completed', $data)) {
            $data['completed_at'] = $data['is_completed'] ? ($task->completed_at ?? now()) : null;
        }

        return $this->tasks->update($task, $data);
    }

    public function toggleCompletion(int $id): Task
    {
        $task = $this->tasks->find($id);
        $newState = !$task->is_completed;

        return $this->tasks->update($task, [
            'is_completed' => $newState,
            'completed_at' => $newState ? now() : null,
        ]);
    }

    public function delete(int $id): void
    {
        $task = $this->tasks->find($id);
        $this->tasks->delete($task);
    }
}