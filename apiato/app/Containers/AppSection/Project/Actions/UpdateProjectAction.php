<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Project\Tasks\FindProjectTask;
use App\Containers\AppSection\Project\Tasks\UpdateProjectTask;
use App\Ship\Parents\Actions\Action;
use App\Ship\Tasks\StorePublicImageTask;
use App\Ship\Tasks\DeletePublicImageTask;

final class UpdateProjectAction extends Action
{
    public function __construct(
        private readonly FindProjectTask $find,
        private readonly UpdateProjectTask $update,
        private readonly StorePublicImageTask $storeImage,
        private readonly DeletePublicImageTask $deleteImage,
    ) {
    }

    public function run(int $id, array $data): Project
    {
        $project = $this->find->run($id);
        $oldPath = $project->cover_image;
        $path = null;
        $replace = array_key_exists('cover_image', $data);
        if ($replace) {
            $path = $data['cover_image'] ? $this->storeImage->run($data['cover_image'], 'projects') : null;
            $data['cover_image'] = $path;
        }
        try {
            $updated = $this->update->run($id, $data);
        } catch (\Throwable $exception) {
            $this->deleteImage->run($path, 'projects');
            throw $exception;
        }
        if ($replace) {
            $this->deleteImage->run($oldPath, 'projects');
        }

        return $updated;
    }
}
