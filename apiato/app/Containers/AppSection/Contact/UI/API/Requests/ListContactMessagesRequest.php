<?php

namespace App\Containers\AppSection\Contact\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

final class ListContactMessagesRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'search' => ['sometimes', 'nullable', 'string', 'max:150'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:20'],
            'status' => ['sometimes', 'in:all,read,unread'],
        ];
    }
}
