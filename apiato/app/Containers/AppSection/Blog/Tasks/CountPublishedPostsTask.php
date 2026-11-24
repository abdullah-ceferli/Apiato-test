<?php

namespace App\Containers\AppSection\Blog\Tasks;

use App\Containers\AppSection\Blog\Data\Repositories\PostRepository;
use App\Containers\AppSection\Blog\Models\Post;
use App\Ship\Parents\Tasks\Task;

final class CountPublishedPostsTask extends Task
{
    public function __construct(private readonly PostRepository $repository)
    {
    }

    public function run(): int
    {
        return $this->repository->publishedCount();
    }
}
