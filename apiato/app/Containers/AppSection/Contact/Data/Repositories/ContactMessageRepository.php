<?php

namespace App\Containers\AppSection\Contact\Data\Repositories;

use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Ship\Parents\Repositories\Repository;

final class ContactMessageRepository extends Repository
{
    public function model(): string
    {
        return ContactMessage::class;
    }

    public function listAdmin(array $filters): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $query = $this->getModel()->newQuery();
        if (($filters['search'] ?? '') !== '') {
            $query->where(static function ($query) use ($filters): void {
                $query->where('name', 'like', '%' . $filters['search'] . '%');
                $query->orWhere('email', 'like', '%' . $filters['search'] . '%');
                $query->orWhere('subject', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (in_array($filters['status'] ?? '', ['read', 'unread'], true)) {
            $query->where('is_read', $filters['status'] === 'read');
        }

        return $query->orderByDesc('created_at')->orderByDesc('id')
            ->paginate((int) ($filters['limit'] ?? 10), ['*'], 'page', (int) ($filters['page'] ?? 1))
            ->appends($filters);
    }

    public function unreadCount(): int
    {
        return $this->getModel()->newQuery()->where('is_read', false)->count();
    }
}
