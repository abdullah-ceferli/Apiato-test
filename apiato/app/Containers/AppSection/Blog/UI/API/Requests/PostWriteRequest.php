<?php

namespace App\Containers\AppSection\Blog\UI\API\Requests;

use App\Ship\Requests\AdminRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class PostWriteRequest extends AdminRequest
{
    protected function prepareForValidation(): void
    {
        if (($this->isMethod('POST') && !$this->filled('slug')) || ($this->has('slug') && !$this->filled('slug'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('title'))]);
        }
    }

    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'title' => [$required, 'required', 'string', 'max:180'],
            'slug' => [$required, 'required', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('posts', 'slug')->ignore($this->route('id'))],
            'excerpt' => [$required, 'required', 'string', 'max:500'],
            'content' => [$required, 'required', 'string', 'max:100000'],
            'category_id' => [$required, 'required', 'integer', 'exists:categories,id'],
            'cover_image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => $this->isMethod('POST') ? ['sometimes', 'boolean', 'declined'] : ['sometimes', 'boolean'],
            'published_at' => ['prohibited'],
            'author_id' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return ['is_published.declined' => 'Create the post as a draft first, then publish it from the edit page.'];
    }
}
