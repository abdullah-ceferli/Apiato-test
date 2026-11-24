<?php

namespace App\Containers\AppSection\Profile\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

final class UpdateProfileRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'full_name' => ['sometimes', 'required', 'string', 'max:120'],
            'profession' => ['sometimes', 'required', 'string', 'max:120'],
            'short_bio' => ['sometimes', 'required', 'string', 'max:500'],
            'about' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'email' => ['sometimes', 'required', 'email', 'max:254'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'location' => ['sometimes', 'nullable', 'string', 'max:150'],
            'github_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'linkedin_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'avatar' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
