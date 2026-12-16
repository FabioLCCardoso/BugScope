<?php

namespace App\Http\Requests;

use App\Enums\Priority;
use App\Enums\Severity;
use App\Enums\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BugRequest extends FormRequest
{
    public function authorize(): bool
    {
        $bug = $this->route('bug');

        return ! $bug || $this->user()->can('update', $bug);
    }

    public function rules(): array
    {
        return [
            'project_id' => $this->route('bug') ? ['prohibited'] : ['required', 'integer', 'min:1'],
            'title' => ['required', 'string', 'min:3', 'max:140'],
            'description' => ['required', 'string', 'max:8000'],
            'status' => ['required', Rule::enum(Status::class)],
            'priority' => ['required', Rule::enum(Priority::class)],
            'severity' => ['required', Rule::enum(Severity::class)],
            'assignee_id' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
