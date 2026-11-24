<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Models\Post;
use App\Containers\AppSection\Blog\Tasks\FindPostTask;
use App\Containers\AppSection\Blog\Tasks\UpdatePostTask;
use App\Ship\Parents\Actions\Action;
use App\Ship\Tasks\StorePublicImageTask;
use App\Ship\Tasks\DeletePublicImageTask;

final class UpdatePostAction extends Action
{
    public function __construct(
        private readonly FindPostTask $find,
        private readonly UpdatePostTask $update,
        private readonly StorePublicImageTask $storeImage,
        private readonly DeletePublicImageTask $deleteImage,
    ) {
    }

    public function run(int $id, array $data): Post
    {
        $post = $this->find->run($id);
        if (($data['is_published'] ?? false) && !$post->published_at) {
            $data['published_at'] = now();
        }
        $oldPath = $post->cover_image;
        $path = null;
        $replace = array_key_exists('cover_image', $data);
        if ($replace) {
            $path = $data['cover_image'] ? $this->storeImage->run($data['cover_image'], 'posts') : null;
            $data['cover_image'] = $path;
        }
        try {
            $updated = $this->update->run($id, $data);
        } catch (\Throwable $exception) {
            $this->deleteImage->run($path, 'posts');
            throw $exception;
        }
        if ($replace) {
            $this->deleteImage->run($oldPath, 'posts');
        }

        return $updated;
    }
}
