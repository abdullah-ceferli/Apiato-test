<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Project\Tasks\CreateProjectTask;
use App\Ship\Parents\Actions\Action;
use App\Ship\Tasks\StorePublicImageTask;
use App\Ship\Tasks\DeletePublicImageTask;

final class CreateProjectAction extends Action
{
    public function __construct(
        private readonly CreateProjectTask $create,
        private readonly StorePublicImageTask $storeImage,
        private readonly DeletePublicImageTask $deleteImage,
    ) {
    }

    public function run(array $data): Project
    {
        $image = $data['cover_image'] ?? null;
        unset($data['cover_image']);
        $data['is_published'] = false;
        $path = $image ? $this->storeImage->run($image, 'projects') : null;
        $data['cover_image'] = $path;
        try {
            return $this->create->run($data);
        } catch (\Throwable $exception) {
            $this->deleteImage->run($path, 'projects');
            throw $exception;
        }
    }
}
