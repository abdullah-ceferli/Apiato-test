<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Profile\Tasks\FindProfileTask;
use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Actions\Action;

final class FindProfileAction extends Action
{
    public function __construct(private readonly FindProfileTask $task)
    {
    }

    public function run(): Profile
    {
        return $this->task->run();
    }
}
