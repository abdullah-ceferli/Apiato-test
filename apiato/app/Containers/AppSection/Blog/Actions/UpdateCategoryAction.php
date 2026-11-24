<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Models\Category;
use App\Containers\AppSection\Blog\Tasks\UpdateCategoryTask;
use App\Ship\Parents\Actions\Action;

final class UpdateCategoryAction extends Action
{
    public function __construct(private readonly UpdateCategoryTask $task)
    {
    }

    public function run(int $id, array $data): Category
    {
        return $this->task->run($id, $data);
    }
}
