<?php

namespace App\Ship\Actions;

use App\Ship\Parents\Actions\Action;

/** Shared Blade page metadata; database CRUD uses the entity's own Actions. */
final class PrepareAdminPageAction extends Action
{
    public function run(string $title, string $resource = '', string $mode = 'list', ?string $id = null): array
    {
        return ['pageTitle' => $title, 'resource' => $resource, 'mode' => $mode, 'recordId' => $id];
    }
}
