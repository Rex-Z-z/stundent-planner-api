<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScheduleTypeRequest;
use App\Services\ScheduleTypeService;

class ScheduleTypeController extends Controller
{
    public function __construct(protected ScheduleTypeService $service) {}

    public function index()
    {
        $types = $this->service->list();

        return $this->success($types, 'Schedule types retrieved.');
    }

    public function store(StoreScheduleTypeRequest $request)
    {
        $type = $this->service->create($request->validated());

        return $this->success($type, 'Schedule type created.', 201);
    }

    public function show(int $id)
    {
        $type = $this->service->find($id);

        return $this->success($type, 'Schedule type retrieved.');
    }

    public function update(StoreScheduleTypeRequest $request, int $id)
    {
        $type = $this->service->find($id);

        if ($type->is_default) {
            return $this->error('Default schedule types cannot be modified.', 403);
        }

        $updated = $this->service->update($id, $request->validated());

        return $this->success($updated, 'Schedule type updated.');
    }

    public function destroy(int $id)
    {
        $type = $this->service->find($id);

        if ($type->is_default) {
            return $this->error('Default schedule types cannot be deleted.', 403);
        }

        if ($type->schedules()->exists()) {
            return $this->error('Cannot delete a schedule type that is currently in use.', 409);
        }

        $this->service->delete($id);

        return $this->success(null, 'Schedule type deleted.');
    }
}