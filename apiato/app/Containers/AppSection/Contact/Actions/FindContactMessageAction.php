<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Containers\AppSection\Contact\Tasks\FindContactMessageTask;
use App\Ship\Parents\Actions\Action;

final class FindContactMessageAction extends Action
{
    public function __construct(private readonly FindContactMessageTask $task)
    {
    }

    public function run(int $id): ContactMessage
    {
        return $this->task->run($id);
    }
}
