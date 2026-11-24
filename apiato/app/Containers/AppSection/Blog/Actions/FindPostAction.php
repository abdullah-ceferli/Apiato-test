<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Tasks\FindPostTask;
use App\Containers\AppSection\Blog\Models\Post;
use App\Ship\Parents\Actions\Action;

final class FindPostAction extends Action
{
    public function __construct(private readonly FindPostTask $task)
    {
    }

    public function run(int $id): Post
    {
        return $this->task->run($id);
    }
}
