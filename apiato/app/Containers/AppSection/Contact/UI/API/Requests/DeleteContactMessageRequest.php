<?php

namespace App\Containers\AppSection\Contact\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

final class DeleteContactMessageRequest extends AdminRequest
{
    public function rules(): array
    {
        return [];
    }
}
