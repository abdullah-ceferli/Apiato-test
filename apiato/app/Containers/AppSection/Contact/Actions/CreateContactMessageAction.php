<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Containers\AppSection\Contact\Tasks\CreateContactMessageTask;
use App\Ship\Parents\Actions\Action;

final class CreateContactMessageAction extends Action
{
    public function __construct(private readonly CreateContactMessageTask $task)
    {
    }

    public function run(array $data): ContactMessage
    {
        return $this->task->run($data);
    }
}
