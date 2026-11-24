<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Containers\AppSection\Contact\Tasks\DeleteContactMessageTask;
use App\Ship\Parents\Actions\Action;

final class DeleteContactMessageAction extends Action
{
    public function __construct(private readonly DeleteContactMessageTask $task)
    {
    }

    public function run(int $id): bool
    {
        return $this->task->run($id);
    }
}
