<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Project\Actions\GetProjectsPageAction;
use App\Ship\Parents\Actions\Action;

final class GetHomePageAction extends Action
{
    public function __construct(private readonly GetProjectsPageAction $projects)
    {
    }

    public function run(): array
    {
        return $this->projects->run(true);
    }
}
