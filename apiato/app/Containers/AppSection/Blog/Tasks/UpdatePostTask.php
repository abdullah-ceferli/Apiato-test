<?php

namespace App\Containers\AppSection\Blog\Tasks;

use App\Containers\AppSection\Blog\Data\Repositories\PostRepository;
use App\Containers\AppSection\Blog\Models\Post;
use App\Ship\Parents\Tasks\Task;

final class UpdatePostTask extends Task
{
    public function __construct(private readonly PostRepository $repository)
    {
    }

    public function run(int $id, array $data): Post
    {
        return $this->repository->adminById($this->repository->update($data, $id)->id);
    }
}
