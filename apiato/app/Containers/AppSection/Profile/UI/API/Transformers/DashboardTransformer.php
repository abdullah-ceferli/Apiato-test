<?php

namespace App\Containers\AppSection\Profile\UI\API\Transformers;

use App\Containers\AppSection\Profile\Data\DTOs\DashboardStats;
use App\Ship\Parents\Transformers\Transformer;

final class DashboardTransformer extends Transformer
{
    public function transform(DashboardStats $stats): array
    {
        return $stats->counts;
    }
}
