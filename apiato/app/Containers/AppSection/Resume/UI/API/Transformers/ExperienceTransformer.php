<?php

namespace App\Containers\AppSection\Resume\UI\API\Transformers;

use App\Containers\AppSection\Resume\Models\Experience;
use App\Ship\Parents\Transformers\Transformer;

final class ExperienceTransformer extends Transformer
{
    public function transform(Experience $record): array
    {
        return [
            'id' => $record->id,
            'company' => $record->company,
            'position' => $record->position,
            'description' => $record->description,
            'started_at' => $record->started_at?->format('Y-m-d'),
            'ended_at' => $record->ended_at?->format('Y-m-d'),
            'is_current' => $record->is_current,
            'sort_order' => $record->sort_order,
        ];
    }
}
