<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreScheduleTypeRequest extends FormRequest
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
        $typeId = $this->route('schedule_type');

        return [
            'name' => ['required', 'string', 'max:100', 'unique:schedule_types,name,' . $typeId],
            'color_hex' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }
}