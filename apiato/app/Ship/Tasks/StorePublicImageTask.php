<?php

namespace App\Ship\Tasks;

use App\Ship\Parents\Tasks\Task;
use Illuminate\Http\UploadedFile;

final class StorePublicImageTask extends Task
{
    public function run(UploadedFile $image, string $folder): string
    {
        $path = $image->store($folder, 'public');
        if (!$path) {
            throw new \RuntimeException('The image could not be saved.');
        }

        return $path;
    }
}
