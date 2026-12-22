<?php

use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\ScheduleTypeController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\ScheduleController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ReminderSettingController;

Route::get('/colors', fn () => response()->json([
    'success' => true,
    'data' => config('planner.default_colors'),
]));

Route::apiResource('subjects', SubjectController::class);
Route::apiResource('schedule-types', ScheduleTypeController::class);
Route::apiResource('tasks', TaskController::class);
Route::patch('tasks/{task}/toggle', [TaskController::class, 'toggle']);
Route::apiResource('schedules', ScheduleController::class);

Route::get('dashboard', [DashboardController::class, 'index']);

Route::get('reminder-settings', [ReminderSettingController::class, 'show']);
Route::put('reminder-settings', [ReminderSettingController::class, 'update']);
Route::get('reminders/upcoming', [ReminderSettingController::class, 'upcoming']);