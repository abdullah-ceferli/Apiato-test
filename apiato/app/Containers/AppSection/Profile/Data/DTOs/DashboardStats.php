<?php

namespace App\Containers\AppSection\Profile\Data\DTOs;

use Apiato\Http\Resources\HasResourceKey;
use Apiato\Http\Resources\ResourceKeyAware;

final readonly class DashboardStats implements ResourceKeyAware
{
    use HasResourceKey;

    public function __construct(public array $counts)
    {
    }
}
