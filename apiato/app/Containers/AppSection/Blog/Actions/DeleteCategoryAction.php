<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Tasks\CategoryHasPostsTask;
use App\Containers\AppSection\Blog\Tasks\DeleteCategoryTask;
use App\Ship\Parents\Actions\Action;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

final class DeleteCategoryAction extends Action
{
    public function __construct(private readonly CategoryHasPostsTask $hasPosts, private readonly DeleteCategoryTask $delete)
    {
    }

    public function run(int $id): bool
    {
        if ($this->hasPosts->run($id)) {
            throw ValidationException::withMessages(['category' => 'This category has posts. Move or delete those posts before deleting it.']);
        }
        try {
            return $this->delete->run($id);
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() === '23000') {
                throw ValidationException::withMessages(['category' => 'This category still has posts and cannot be deleted.']);
            }
            throw $exception;
        }
    }
}
