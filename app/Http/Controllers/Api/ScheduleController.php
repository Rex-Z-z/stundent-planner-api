<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScheduleRequest;
use App\Services\ScheduleService;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __construct(protected ScheduleService $service) {}

    public function index(Request $request)
    {
        $schedules = $this->service->list(
            $request->only(['schedule_type_id', 'subject_id', 'date', 'repeat_weekly'])
        );

        return $this->success($schedules, 'Schedules retrieved.');
    }

    public function store(StoreScheduleRequest $request)
    {
        $schedule = $this->service->create($request->validated());

        return $this->success($schedule, 'Schedule created.', 201);
    }

    public function show(int $id)
    {
        $schedule = $this->service->find($id);

        return $this->success($schedule, 'Schedule retrieved.');
    }

    public function update(StoreScheduleRequest $request, int $id)
    {
        $schedule = $this->service->update($id, $request->validated());

        return $this->success($schedule, 'Schedule updated.');
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return $this->success(null, 'Schedule deleted.');
    }
}