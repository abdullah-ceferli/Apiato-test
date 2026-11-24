<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Models\Post;
use App\Containers\AppSection\Blog\Tasks\CreatePostTask;
use App\Ship\Parents\Actions\Action;
use App\Ship\Tasks\StorePublicImageTask;
use App\Ship\Tasks\DeletePublicImageTask;

final class CreatePostAction extends Action
{
    public function __construct(
        private readonly CreatePostTask $create,
        private readonly StorePublicImageTask $storeImage,
        private readonly DeletePublicImageTask $deleteImage,
    ) {
    }

    public function run(array $data, int $authorId): Post
    {
        $image = $data['cover_image'] ?? null;
        unset($data['cover_image']);
        $data['author_id'] = $authorId;
        $data['is_published'] = false;
        $data['published_at'] = null;
        $path = $image ? $this->storeImage->run($image, 'posts') : null;
        $data['cover_image'] = $path;
        try {
            return $this->create->run($data);
        } catch (\Throwable $exception) {
            $this->deleteImage->run($path, 'posts');
            throw $exception;
        }
    }
}
