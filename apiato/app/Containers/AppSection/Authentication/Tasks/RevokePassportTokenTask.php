<?php

namespace App\Containers\AppSection\Authentication\Tasks;

use App\Containers\AppSection\Authentication\Data\Repositories\PassportTokenRepository;
use App\Ship\Parents\Tasks\Task;

final class RevokePassportTokenTask extends Task
{
    public function __construct(private readonly PassportTokenRepository $repository)
    {
    }

    public function run(?string $id): void
    {
        $this->repository->revokePair($id);
    }
}
