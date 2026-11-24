<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Tasks\ListPublicCategoriesTask;
use App\Ship\Parents\Actions\Action;
use Illuminate\Database\Eloquent\Collection;

final class ListPublicCategoriesAction extends Action
{
    public function __construct(private readonly ListPublicCategoriesTask $task)
    {
    }

    public function run(): Collection
    {
        return $this->task->run();
    }
}
