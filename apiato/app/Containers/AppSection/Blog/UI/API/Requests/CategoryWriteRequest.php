<?php

namespace App\Containers\AppSection\Blog\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

abstract class CategoryWriteRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        if (($this->isMethod('POST') && !$this->filled('slug')) || ($this->has('slug') && !$this->filled('slug'))) {
            $this->merge(['slug' => \Illuminate\Support\Str::slug((string) $this->input('name'))]);
        }
    }

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'required', 'string', 'max:100'],
            'slug' => [$required, 'required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', \Illuminate\Validation\Rule::unique('categories', 'slug')->ignore($this->route('id'))],
        ];
    }
}
