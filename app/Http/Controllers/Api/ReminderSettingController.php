<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateReminderSettingRequest;
use App\Services\ReminderService;

class ReminderSettingController extends Controller
{
    public function __construct(protected ReminderService $service) {}

    public function show()
    {
        $settings = $this->service->getSettings();

        return $this->success($settings, 'Reminder settings retrieved.');
    }

    public function update(UpdateReminderSettingRequest $request)
    {
        $settings = $this->service->updateSettings($request->validated());

        return $this->success($settings, 'Reminder settings updated.');
    }

    public function upcoming()
    {
        $reminders = $this->service->getUpcomingReminders();

        return $this->success($reminders, 'Upcoming reminders retrieved.');
    }
}