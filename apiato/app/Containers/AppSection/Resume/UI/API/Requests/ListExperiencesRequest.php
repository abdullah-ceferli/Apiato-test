<?php

namespace App\Containers\AppSection\Resume\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

final class ListExperiencesRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:150'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:20'],

        ];
    }
}
