<?php

namespace App\Containers\AppSection\Resume\Models;

use App\Ship\Parents\Models\Model;

final class Experience extends Model
{
    protected $fillable = ['company', 'position', 'description', 'started_at', 'ended_at', 'is_current', 'sort_order'];

    protected $casts = [
        'started_at' => 'immutable_date',
        'ended_at' => 'immutable_date',
        'is_current' => 'boolean',
        'sort_order' => 'integer',
    ];
}
