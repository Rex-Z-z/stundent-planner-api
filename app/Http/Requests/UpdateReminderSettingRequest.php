<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReminderSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Preset options: 1h (60), 24h (1440), 2d (2880) or custom positive minutes
            'default_task_reminder_minutes' => ['required', 'integer', 'min:1', 'max:10080'],
            // Preset options: 15m, 45m, 60m or custom positive minutes
            'default_schedule_reminder_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'task_reminder_enabled' => ['boolean'],
            'schedule_reminder_enabled' => ['boolean'],
            'daily_morning_summary_enabled' => ['boolean'],
            'study_streak_milestones_enabled' => ['boolean'],
        ];
    }
}
