<?php

namespace App\Containers\AppSection\Project\Data\Repositories;

use App\Containers\AppSection\Project\Models\Project;
use App\Ship\Parents\Repositories\Repository;

final class ProjectRepository extends Repository
{
    public function model(): string
    {
        return Project::class;
    }

    public function listAdmin(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->getModel()->newQuery();
        if (($filters['search'] ?? '') !== '') {
            $query->where(static function ($query) use ($filters): void {
                $query->where('title', 'like', '%' . $filters['search'] . '%');
                $query->orWhere('summary', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (in_array($filters['status'] ?? '', ['published', 'draft'], true)) {
            $query->where('is_published', $filters['status'] === 'published');
        }

        return $query->orderBy('sort_order')->orderBy('id')
            ->paginate((int) ($filters['limit'] ?? 10), ['*'], 'page', (int) ($filters['page'] ?? 1))
            ->appends($filters);
    }

    public function published(bool $featured = false): \Illuminate\Database\Eloquent\Collection
    {
        return $this->getModel()->newQuery()->where('is_published', true)
            ->when($featured, static fn ($query) => $query->where('is_featured', true))
            ->orderBy('sort_order')->orderBy('id')->get();
    }

    public function publishedBySlug(string $slug): Project
    {
        return $this->getModel()->newQuery()->where('is_published', true)->where('slug', $slug)->firstOrFail();
    }

    public function statistics(): array
    {
        return [
            'total_projects' => $this->getModel()->newQuery()->count(),
            'published_projects' => $this->getModel()->newQuery()->where('is_published', true)->count(),
        ];
    }
}
