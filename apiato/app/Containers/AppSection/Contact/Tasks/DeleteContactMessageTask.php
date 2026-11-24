<?php

namespace App\Containers\AppSection\Contact\Tasks;

use App\Containers\AppSection\Contact\Data\Repositories\ContactMessageRepository;
use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Ship\Parents\Tasks\Task;

final class DeleteContactMessageTask extends Task
{
    public function __construct(private readonly ContactMessageRepository $repository)
    {
    }

    public function run(int $id): bool
    {
        return (bool) $this->repository->delete($id);
    }
}
