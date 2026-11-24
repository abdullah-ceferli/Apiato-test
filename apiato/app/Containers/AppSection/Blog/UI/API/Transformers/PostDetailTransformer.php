<?php

namespace App\Containers\AppSection\Blog\UI\API\Transformers;

use App\Containers\AppSection\Blog\Models\Post;

final class PostDetailTransformer extends PostTransformer
{
    public function transform(Post $post): array
    {
        return parent::transform($post) + ['content' => $post->content];
    }
}
