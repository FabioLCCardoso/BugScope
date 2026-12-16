<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        $project = $this->route('project');

        return ! $project || $this->user()->can('update', $project);
    }

    public function rules(): array
    {
        $unique = Rule::unique('projects', 'name')->where('owner_id', $this->user()->id);
        if ($project = $this->route('project')) {
            $unique->ignore($project);
        }

        return ['name' => ['required', 'string', 'min:2', 'max:80', $unique], 'description' => ['nullable', 'string', 'max:2000']];
    }
}
