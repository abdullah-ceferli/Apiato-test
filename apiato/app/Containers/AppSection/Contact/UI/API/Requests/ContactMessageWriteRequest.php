<?php

namespace App\Containers\AppSection\Contact\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

abstract class ContactMessageWriteRequest extends AdminRequest
{
    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'is_read' => ['required', 'boolean'],
        ];
    }
}
