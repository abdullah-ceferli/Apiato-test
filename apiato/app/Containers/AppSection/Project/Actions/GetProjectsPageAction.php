<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Profile\Actions\FindProfileAction;
use App\Containers\AppSection\Profile\UI\API\Transformers\ProfileTransformer;
use App\Containers\AppSection\Project\Tasks\ListPublishedProjectsTask;
use App\Containers\AppSection\Project\UI\API\Transformers\ProjectTransformer;
use App\Ship\Parents\Actions\Action;

final class GetProjectsPageAction extends Action
{
    public function __construct(
        private readonly FindProfileAction $profile,
        private readonly ListPublishedProjectsTask $projects,
        private readonly ProfileTransformer $profileTransformer,
        private readonly ProjectTransformer $projectTransformer,
    ) {
    }

    public function run(bool $featured = false): array
    {
        $profile = $this->profile->run();

        return [
            'profile' => $profile,
            'siteData' => [
                'profile' => $this->profileTransformer->transform($profile),
                'projects' => $this->projects->run($featured)->map(fn ($project) => $this->projectTransformer->transform($project))->all(),
            ],
        ];
    }
}
