<?php

namespace App\Containers\AppSection\Resume\Models;

use App\Ship\Parents\Models\Model;

final class Skill extends Model
{
    protected $fillable = ['name', 'category', 'sort_order'];

    protected $casts = [
        'sort_order' => 'integer',
    ];
}
