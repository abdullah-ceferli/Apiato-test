<?php

namespace App\Containers\AppSection\Blog\Data\Repositories;

use App\Containers\AppSection\Blog\Models\Category;
use App\Ship\Parents\Repositories\Repository;

final class CategoryRepository extends Repository
{
    public function model(): string
    {
        return Category::class;
    }

    public function listAdmin(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->getModel()->newQuery()->withCount('posts');
        if (($filters['search'] ?? '') !== '') {
            $query->where(static function ($query) use ($filters): void {
                $query->where('name', 'like', '%' . $filters['search'] . '%');
                $query->orWhere('slug', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderByDesc('created_at')->orderByDesc('id')
            ->paginate((int) ($filters['limit'] ?? 10), ['*'], 'page', (int) ($filters['page'] ?? 1))
            ->appends($filters);
    }

    public function publicCategories(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->getModel()->newQuery()->withCount([
            'posts' => static fn ($query) => $query->where('is_published', true)->whereNotNull('published_at'),
        ])->orderBy('name')->get();
    }

    public function hasPosts(int $id): bool
    {
        return $this->getModel()->newQuery()->findOrFail($id)->posts()->exists();
    }
}
