<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Ship\Actions\PrepareAdminPageAction;
use App\Ship\Parents\Controllers\WebController;
use App\Ship\Requests\AdminReadRequest;
use Illuminate\Contracts\View\View;

final class SkillController extends WebController
{
    public function adminIndex(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('Skills', 'skills'));
    }

    public function create(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('New skill', 'skills', 'create'));
    }

    public function edit(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('Edit skill', 'skills', 'edit', (string) $request->route('id')));
    }
}
