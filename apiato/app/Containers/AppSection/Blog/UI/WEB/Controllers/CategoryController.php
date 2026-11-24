<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;

use App\Ship\Actions\PrepareAdminPageAction;
use App\Ship\Parents\Controllers\WebController;
use App\Ship\Requests\AdminReadRequest;
use Illuminate\Contracts\View\View;

final class CategoryController extends WebController
{
    public function adminIndex(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('Categories', 'categories'));
    }

    public function create(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('New category', 'categories', 'create'));
    }

    public function edit(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('Edit category', 'categories', 'edit', (string) $request->route('id')));
    }
}
