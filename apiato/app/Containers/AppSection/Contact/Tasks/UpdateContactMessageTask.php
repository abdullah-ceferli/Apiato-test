<?php

namespace App\Containers\AppSection\Contact\Tasks;

use App\Containers\AppSection\Contact\Data\Repositories\ContactMessageRepository;
use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Ship\Parents\Tasks\Task;

final class UpdateContactMessageTask extends Task
{
    public function __construct(private readonly ContactMessageRepository $repository)
    {
    }

    public function run(int $id, array $data): ContactMessage
    {
        return $this->repository->update($data, $id)->refresh();
    }
}
