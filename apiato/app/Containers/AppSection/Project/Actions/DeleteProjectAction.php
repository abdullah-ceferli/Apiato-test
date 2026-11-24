<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Tasks\FindProjectTask;
use App\Containers\AppSection\Project\Tasks\DeleteProjectTask;
use App\Ship\Parents\Actions\Action;
use App\Ship\Tasks\DeletePublicImageTask;

final class DeleteProjectAction extends Action
{
    public function __construct(
        private readonly FindProjectTask $find,
        private readonly DeleteProjectTask $delete,
        private readonly DeletePublicImageTask $deleteImage,
    ) {
    }

    public function run(int $id): void
    {
        $project = $this->find->run($id);
        $path = $project->cover_image;
        $this->delete->run($id);
        $this->deleteImage->run($path, 'projects');
    }
}
