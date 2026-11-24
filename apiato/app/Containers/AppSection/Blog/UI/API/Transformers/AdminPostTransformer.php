<?php

namespace App\Containers\AppSection\Blog\UI\API\Transformers;

use App\Containers\AppSection\Blog\Models\Post;

final class AdminPostTransformer extends PostTransformer
{
    public function transform(Post $post): array
    {
        return parent::transform($post) + [
            'content' => $post->content,
            'category_id' => $post->category_id,
            'author_id' => $post->author_id,
            'is_published' => $post->is_published,
            'created_at' => $post->created_at?->toIso8601String(),
        ];
    }
}
