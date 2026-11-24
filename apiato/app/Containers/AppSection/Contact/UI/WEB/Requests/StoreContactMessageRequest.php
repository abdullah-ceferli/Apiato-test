<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request;

final class StoreContactMessageRequest extends Request
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:254'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:10000'],
        ];
    }
}
