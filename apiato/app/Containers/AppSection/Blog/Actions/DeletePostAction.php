<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Tasks\FindPostTask;
use App\Containers\AppSection\Blog\Tasks\DeletePostTask;
use App\Ship\Parents\Actions\Action;
use App\Ship\Tasks\DeletePublicImageTask;

final class DeletePostAction extends Action
{
    public function __construct(
        private readonly FindPostTask $find,
        private readonly DeletePostTask $delete,
        private readonly DeletePublicImageTask $deleteImage,
    ) {
    }

    public function run(int $id): void
    {
        $post = $this->find->run($id);
        $path = $post->cover_image;
        $this->delete->run($id);
        $this->deleteImage->run($path, 'posts');
    }
}
