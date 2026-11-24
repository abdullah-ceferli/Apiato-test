<?php

namespace App\Containers\AppSection\Contact\Tasks;

use App\Containers\AppSection\Contact\Data\Repositories\ContactMessageRepository;
use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Ship\Parents\Tasks\Task;

final class CreateContactMessageTask extends Task
{
    public function __construct(private readonly ContactMessageRepository $repository)
    {
    }

    public function run(array $data): ContactMessage
    {
        return $this->repository->create(array_replace($data, ['is_read' => false]))->refresh();
    }
}
