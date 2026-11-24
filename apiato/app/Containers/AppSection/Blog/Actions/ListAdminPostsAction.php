<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Tasks\ListAdminPostsTask;
use App\Containers\AppSection\Blog\Models\Post;
use App\Ship\Parents\Actions\Action;

final class ListAdminPostsAction extends Action
{
    public function __construct(private readonly ListAdminPostsTask $task)
    {
    }

    public function run(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->task->run($filters);
    }
}
