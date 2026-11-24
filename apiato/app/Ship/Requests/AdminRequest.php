<?php

namespace App\Ship\Requests;

use App\Ship\Parents\Requests\Request;

abstract class AdminRequest extends Request
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }
}
