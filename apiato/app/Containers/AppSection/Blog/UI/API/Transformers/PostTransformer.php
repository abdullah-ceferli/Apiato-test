<?php

namespace App\Containers\AppSection\Blog\UI\API\Transformers;

use App\Containers\AppSection\Blog\Models\Post;
use App\Ship\Parents\Transformers\Transformer;

class PostTransformer extends Transformer
{
    public function transform(Post $post): array
    {
        return [
            'id' => $post->id,
            'title' => $post->title,
            'slug' => $post->slug,
            'excerpt' => $post->excerpt,
            'cover_image' => $post->cover_image_url,
            'published_at' => $post->published_at?->toIso8601String(),
            'category' => ['name' => $post->category->name, 'slug' => $post->category->slug],
            'author' => ['name' => $post->author->name],
        ];
    }
}
