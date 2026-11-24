<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Profile\Actions\FindProfileAction;
use App\Containers\AppSection\Profile\UI\API\Transformers\ProfileTransformer;
use App\Containers\AppSection\Project\Tasks\FindPublishedProjectBySlugTask;
use App\Containers\AppSection\Project\UI\API\Transformers\ProjectTransformer;
use App\Ship\Parents\Actions\Action;

final class GetProjectPageAction extends Action
{
    public function __construct(
        private readonly FindProfileAction $profile,
        private readonly FindPublishedProjectBySlugTask $project,
        private readonly ProfileTransformer $profileTransformer,
        private readonly ProjectTransformer $projectTransformer,
    ) {
    }

    public function run(string $slug): array
    {
        $profile = $this->profile->run();
        $project = $this->project->run($slug);

        return [
            'profile' => $profile,
            'project' => $project,
            'siteData' => ['profile' => $this->profileTransformer->transform($profile), 'projects' => [$this->projectTransformer->transform($project)]],
        ];
    }
}
