<?php

namespace App\Containers\AppSection\Blog\Tasks;

use App\Containers\AppSection\Blog\Data\Repositories\PostRepository;
use App\Containers\AppSection\Blog\Models\Post;
use App\Ship\Parents\Tasks\Task;

final class ListPublicPostsTask extends Task
{
    public function __construct(private readonly PostRepository $repository)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->repository->publicPage($filters);
    }
}
