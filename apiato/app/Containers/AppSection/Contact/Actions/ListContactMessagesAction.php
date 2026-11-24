<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Containers\AppSection\Contact\Tasks\ListContactMessageTask;
use App\Ship\Parents\Actions\Action;

final class ListContactMessagesAction extends Action
{
    public function __construct(private readonly ListContactMessageTask $task)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->task->run($filters);
    }
}
