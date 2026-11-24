<?php

namespace App\Containers\AppSection\Project\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

final class ListProjectsRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:150'],
            'status' => ['sometimes', 'in:all,published,draft'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:20'],
        ];
    }
}
