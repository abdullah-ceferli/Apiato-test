<?php

namespace App\Containers\AppSection\Contact\Models;

use App\Ship\Parents\Models\Model;

final class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'subject', 'message', 'is_read'];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
