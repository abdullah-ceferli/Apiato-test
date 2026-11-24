<?php

namespace App\Containers\AppSection\Contact\Tasks;

use App\Containers\AppSection\Contact\Data\Repositories\ContactMessageRepository;
use App\Ship\Parents\Tasks\Task;

final class CountUnreadMessagesTask extends Task
{
    public function __construct(private readonly ContactMessageRepository $repository)
    {
    }

    public function run(): int
    {
        return $this->repository->unreadCount();
    }
}
