<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(protected TaskService $service) {}

    public function index(Request $request)
    {
        $tasks = $this->service->list(
            $request->only(['subject_id', 'is_completed', 'priority'])
        );

        return $this->success($tasks, 'Tasks retrieved.');
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $this->service->create($request->validated());

        return $this->success($task, 'Task created.', 201);
    }

    public function show(int $id)
    {
        $task = Task::with('subject')->findOrFail($id);

        return $this->success($task, 'Task retrieved.');
    }

    public function update(StoreTaskRequest $request, int $id)
    {
        $task = $this->service->update($id, $request->validated());

        return $this->success($task, 'Task updated.');
    }

    public function toggle(int $id)
    {
        $task = $this->service->toggleCompletion($id);

        return $this->success($task, 'Task completion updated.');
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return $this->success(null, 'Task deleted.');
    }
}