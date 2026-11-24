<?php

namespace App\Containers\AppSection\Resume\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

abstract class SkillWriteRequest extends AdminRequest
{
    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'name' => [$required, 'required', 'string', 'max:100'],
            'category' => [$required, 'required', 'string', 'max:100'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:100000'],
        ];
    }
}
