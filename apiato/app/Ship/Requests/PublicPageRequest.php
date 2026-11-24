<?php

namespace App\Ship\Requests;

use App\Ship\Parents\Requests\Request;

final class PublicPageRequest extends Request
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [];
    }
}
