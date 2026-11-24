<?php

namespace App\Containers\AppSection\Resume\UI\API\Transformers;

use App\Containers\AppSection\Resume\Models\Skill;
use App\Ship\Parents\Transformers\Transformer;

final class SkillTransformer extends Transformer
{
    public function transform(Skill $record): array
    {
        return [
            'id' => $record->id,
            'name' => $record->name,
            'category' => $record->category,
            'sort_order' => $record->sort_order,
        ];
    }
}
