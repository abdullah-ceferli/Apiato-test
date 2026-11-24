<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Containers\AppSection\Contact\Tasks\UpdateContactMessageTask;
use App\Ship\Parents\Actions\Action;

final class UpdateContactMessageAction extends Action
{
    public function __construct(private readonly UpdateContactMessageTask $task)
    {
    }

    public function run(int $id, array $data): ContactMessage
    {
        return $this->task->run($id, $data);
    }
}
