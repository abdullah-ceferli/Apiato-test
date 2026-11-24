<?php

namespace App\Containers\AppSection\Resume\Data\Repositories;

use App\Containers\AppSection\Resume\Models\Skill;
use App\Ship\Parents\Repositories\Repository;

final class SkillRepository extends Repository
{
    public function model(): string
    {
        return Skill::class;
    }

    public function listAdmin(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->getModel()->newQuery();
        if (($filters['search'] ?? '') !== '') {
            $query->where(static function ($query) use ($filters): void {
                $query->where('name', 'like', '%' . $filters['search'] . '%');
                $query->orWhere('category', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('sort_order')->orderBy('id')
            ->paginate((int) ($filters['limit'] ?? 10), ['*'], 'page', (int) ($filters['page'] ?? 1))
            ->appends($filters);
    }

    public function ordered(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->getModel()->newQuery()->orderBy('sort_order')->orderBy('id')->get();
    }
}
