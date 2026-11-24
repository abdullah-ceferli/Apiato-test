<?php

namespace App\Containers\AppSection\Authentication\Data\Repositories;

use App\Ship\Parents\Repositories\Repository;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\Passport;

final class PassportTokenRepository extends Repository
{
    public function model(): string
    {
        return Passport::tokenModel();
    }

    public function validForUser(?string $id, int $userId): bool
    {
        return $id && $this->getModel()->newQuery()->whereKey($id)->where('user_id', $userId)
            ->where('revoked', false)->where('expires_at', '>', now())->exists();
    }

    public function revokePair(?string $id): void
    {
        if (!$id) {
            return;
        }
        DB::transaction(function () use ($id): void {
            Passport::refreshToken()->newQuery()->where('access_token_id', $id)->update(['revoked' => true]);
            $this->getModel()->newQuery()->whereKey($id)->update(['revoked' => true]);
        });
    }
}
