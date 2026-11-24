<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Containers\AppSection\Profile\Tasks\FindProfileTask;
use App\Containers\AppSection\Profile\Tasks\UpdateProfileTask;
use App\Ship\Parents\Actions\Action;
use App\Ship\Tasks\StorePublicImageTask;
use App\Ship\Tasks\DeletePublicImageTask;

final class UpdateProfileAction extends Action
{
    public function __construct(
        private readonly FindProfileTask $find,
        private readonly UpdateProfileTask $update,
        private readonly StorePublicImageTask $storeImage,
        private readonly DeletePublicImageTask $deleteImage,
    ) {
    }

    public function run(array $data): Profile
    {
        $profile = $this->find->run();
        $oldPath = $profile->avatar;
        $path = null;
        $replace = array_key_exists('avatar', $data);
        if ($replace) {
            $path = $data['avatar'] ? $this->storeImage->run($data['avatar'], 'profiles') : null;
            $data['avatar'] = $path;
        }
        try {
            $updated = $this->update->run($profile->id, $data);
        } catch (\Throwable $exception) {
            $this->deleteImage->run($path, 'profiles');
            throw $exception;
        }
        if ($replace) {
            $this->deleteImage->run($oldPath, 'profiles');
        }

        return $updated;
    }
}
