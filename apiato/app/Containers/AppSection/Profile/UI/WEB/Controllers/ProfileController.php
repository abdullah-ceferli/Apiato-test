<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Controllers;

use App\Containers\AppSection\Profile\Actions\GetHomePageAction;
use App\Containers\AppSection\Profile\Actions\GetAboutPageAction;
use App\Ship\Actions\PrepareAdminPageAction;
use App\Ship\Parents\Controllers\WebController;
use App\Ship\Requests\AdminReadRequest;
use App\Ship\Requests\PublicPageRequest;
use Illuminate\Contracts\View\View;

final class ProfileController extends WebController
{
    public function home(PublicPageRequest $request, GetHomePageAction $action): View
    {
        $data = $action->run();

        return view('appSection@profile::home', $data + [
            'pageTitle' => $data['profile']->full_name . ' — ' . $data['profile']->profession,
            'pageDescription' => $data['profile']->short_bio,
        ]);
    }

    public function about(PublicPageRequest $request, GetAboutPageAction $action): View
    {
        $data = $action->run();

        return view('appSection@profile::about', $data + [
            'pageTitle' => 'About — ' . $data['profile']->full_name,
            'pageDescription' => $data['profile']->short_bio,
        ]);
    }

    public function dashboard(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.dashboard', $action->run('Overview'));
    }

    public function adminProfile(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.profile', $action->run('Profile'));
    }
}
