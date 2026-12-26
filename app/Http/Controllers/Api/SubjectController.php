<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubjectRequest;
use App\Services\SubjectService;

class SubjectController extends Controller
{
    public function __construct(protected SubjectService $service) {}

    public function index()
    {
        $subjects = $this->service->list();

        return $this->success($subjects, 'Subjects retrieved.');
    }

    public function store(StoreSubjectRequest $request)
    {
        $subject = $this->service->create($request->validated());

        return $this->success($subject, 'Subject created.', 201);
    }

    public function show(int $id)
    {
        $subject = $this->service->find($id);

        return $this->success($subject, 'Subject retrieved.');
    }

    public function update(StoreSubjectRequest $request, int $id)
    {
        $subject = $this->service->update($id, $request->validated());

        return $this->success($subject, 'Subject updated.');
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return $this->success(null, 'Subject deleted.');
    }
}