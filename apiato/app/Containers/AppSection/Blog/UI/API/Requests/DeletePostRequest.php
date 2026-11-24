<?php

namespace App\Containers\AppSection\Blog\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

final class DeletePostRequest extends AdminRequest
{
    public function rules(): array
    {
        return [];
    }
}
