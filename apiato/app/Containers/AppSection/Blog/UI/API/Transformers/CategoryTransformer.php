<?php

namespace App\Containers\AppSection\Blog\UI\API\Transformers;

use App\Containers\AppSection\Blog\Models\Category;
use App\Ship\Parents\Transformers\Transformer;

final class CategoryTransformer extends Transformer
{
    public function transform(Category $record): array
    {
        return [
            'id' => $record->id,
            'name' => $record->name,
            'slug' => $record->slug,
            'posts_count' => (int) ($record->getAttributes()['posts_count'] ?? 0),
        ];
    }
}
