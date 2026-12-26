<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'schedule_type_id' => ['required', 'exists:schedule_types,id'],
            'title' => ['required', 'string', 'max:255'],
            'schedule_date' => ['nullable', 'date'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'repeat_weekly' => ['boolean'],
            'repeat_days' => ['nullable', 'array'],
            'repeat_days.*' => ['in:mon,tue,wed,thu,fri,sat,sun'],
            'reminder_enabled' => ['boolean'],
            'is_completed' => ['boolean'],
            'note' => ['nullable', 'string'],
        ];
    }
}