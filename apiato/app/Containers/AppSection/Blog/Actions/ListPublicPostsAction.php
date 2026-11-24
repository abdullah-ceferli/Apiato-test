<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Tasks\ListPublicPostsTask;
use App\Containers\AppSection\Blog\Models\Post;
use App\Ship\Parents\Actions\Action;

final class ListPublicPostsAction extends Action
{
    public function __construct(private readonly ListPublicPostsTask $task)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->task->run($filters);
    }
}
