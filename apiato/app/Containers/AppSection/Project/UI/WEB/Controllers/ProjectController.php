<?php

namespace App\Containers\AppSection\Project\UI\WEB\Controllers;

use App\Containers\AppSection\Project\Actions\GetProjectsPageAction;
use App\Containers\AppSection\Project\Actions\GetProjectPageAction;
use App\Ship\Actions\PrepareAdminPageAction;
use App\Ship\Parents\Controllers\WebController;
use App\Ship\Requests\AdminReadRequest;
use App\Ship\Requests\PublicPageRequest;
use Illuminate\Contracts\View\View;

final class ProjectController extends WebController
{
    public function publicIndex(PublicPageRequest $request, GetProjectsPageAction $action): View
    {
        $data = $action->run();

        return view('appSection@project::index', $data + [
            'pageTitle' => 'Projects — ' . $data['profile']->full_name,
            'pageDescription' => 'Published projects by ' . $data['profile']->full_name . '.',
        ]);
    }

    public function publicShow(PublicPageRequest $request, GetProjectPageAction $action): View
    {
        $data = $action->run((string) $request->route('slug'));

        return view('appSection@project::show', $data + [
            'pageTitle' => $data['project']->title . ' — ' . $data['profile']->full_name,
            'pageDescription' => $data['project']->summary,
            'slug' => $data['project']->slug,
        ]);
    }

    public function adminIndex(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('Projects', 'projects'));
    }

    public function create(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('New project', 'projects', 'create'));
    }

    public function edit(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('Edit project', 'projects', 'edit', (string) $request->route('id')));
    }
}
