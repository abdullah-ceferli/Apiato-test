<?php

namespace App\Ship\Tasks;

use App\Ship\Parents\Tasks\Task;
use Illuminate\Support\Facades\Storage;

final class DeletePublicImageTask extends Task
{
    public function run(?string $path, string $folder): void
    {
        if ($path && str_starts_with($path, $folder . '/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
