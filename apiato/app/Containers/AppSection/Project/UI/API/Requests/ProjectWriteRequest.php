<?php

namespace App\Containers\AppSection\Project\UI\API\Requests;

use App\Ship\Requests\AdminRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class ProjectWriteRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        if (($this->isMethod('POST') && !$this->filled('slug')) || ($this->has('slug') && !$this->filled('slug'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('title'))]);
        }
        if (is_string($this->input('technologies'))) {
            $decoded = json_decode($this->input('technologies'), true);
            if (is_array($decoded)) {
                $this->merge(['technologies' => $decoded]);
            }
        }
    }

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'title' => [$required, 'required', 'string', 'max:180'],
            'slug' => [$required, 'required', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('projects', 'slug')->ignore($this->route('id'))],
            'summary' => [$required, 'required', 'string', 'max:500'],
            'description' => [$required, 'required', 'string', 'max:50000'],
            'technologies' => [$required, 'required', 'array', 'max:20'],
            'technologies.*' => ['required', 'string', 'max:60'],
            'github_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'demo_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'cover_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => $this->isMethod('POST') ? ['sometimes', 'boolean', 'declined'] : ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:100000'],
        ];
    }

    public function messages(): array
    {
        return ['is_published.declined' => 'Create the project as a draft first, then publish it from the edit page.'];
    }
}
