<?php

namespace App\Containers\AppSection\Blog\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

final class ListAdminPostsRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:150'],
            'status' => ['sometimes', 'in:all,published,draft'],
            'category_id' => ['sometimes', 'nullable', 'integer', 'exists:categories,id'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:20'],
        ];
    }
}
