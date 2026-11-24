<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Tasks\FindPublishedPostBySlugTask;
use App\Containers\AppSection\Blog\Models\Post;
use App\Ship\Parents\Actions\Action;

final class FindPublishedPostBySlugAction extends Action
{
    public function __construct(private readonly FindPublishedPostBySlugTask $task)
    {
    }

    public function run(string $slug): Post
    {
        return $this->task->run($slug);
    }
}
