<?php

namespace App\Http\Requests\Task;

use App\Http\Enums\TaskPriority;
use App\Http\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class TaskRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|string",
            "description" => "nullable|string",
            "status" => ["required", new Enum(TaskStatus::class)],
            "priority" => ["required", new Enum(TaskPriority::class)],
            "deadline" => "required|date_format:Y-m-d|after:today",
        ];
    }
}
