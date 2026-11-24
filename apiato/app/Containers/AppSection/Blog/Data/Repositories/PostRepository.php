<?php

namespace App\Containers\AppSection\Blog\Data\Repositories;

use App\Containers\AppSection\Blog\Models\Post;
use App\Ship\Parents\Repositories\Repository;

final class PostRepository extends Repository
{
    public function model(): string
    {
        return Post::class;
    }

    public function listAdmin(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->getModel()->newQuery()->with(['category', 'author']);
        if (($filters['search'] ?? '') !== '') {
            $query->where(static function ($query) use ($filters): void {
                $query->where('title', 'like', '%' . $filters['search'] . '%');
                $query->orWhere('excerpt', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (in_array($filters['status'] ?? '', ['published', 'draft'], true)) {
            $query->where('is_published', $filters['status'] === 'published');
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        return $query->orderByDesc('created_at')->orderByDesc('id')
            ->paginate((int) ($filters['limit'] ?? 10), ['*'], 'page', (int) ($filters['page'] ?? 1))
            ->appends($filters);
    }

    private function publicQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return $this->getModel()->newQuery()->where('is_published', true)->whereNotNull('published_at');
    }

    public function publicPage(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->publicQuery()->with(['category', 'author']);
        if (($filters['search'] ?? '') !== '') {
            $query->where(static fn ($query) => $query->where('title', 'like', '%' . $filters['search'] . '%')
                ->orWhere('excerpt', 'like', '%' . $filters['search'] . '%'));
        }
        if (!empty($filters['category'])) {
            $query->whereHas('category', static fn ($query) => $query->where('slug', $filters['category']));
        }

        return $query->orderByDesc('published_at')->orderByDesc('id')
            ->paginate((int) ($filters['limit'] ?? 6),
                ['id', 'author_id', 'category_id', 'title', 'slug', 'excerpt', 'cover_image', 'is_published', 'published_at'],
                'page', (int) ($filters['page'] ?? 1))
            ->appends($filters);
    }

    public function publishedBySlug(string $slug): Post
    {
        return $this->publicQuery()->with(['category', 'author'])->where('slug', $slug)->firstOrFail();
    }

    public function adminById(int $id): Post
    {
        return $this->getModel()->newQuery()->with(['category', 'author'])->findOrFail($id);
    }

    public function publishedCount(): int
    {
        return $this->publicQuery()->count();
    }
}
