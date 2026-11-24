<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Controllers;

use App\Containers\AppSection\Contact\Actions\CreateContactMessageAction;
use App\Containers\AppSection\Contact\UI\WEB\Requests\StoreContactMessageRequest;
use App\Containers\AppSection\Profile\Actions\GetPublicProfilePageAction;
use App\Ship\Actions\PrepareAdminPageAction;
use App\Ship\Parents\Controllers\WebController;
use App\Ship\Requests\AdminReadRequest;
use App\Ship\Requests\PublicPageRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

final class ContactController extends WebController
{
    public function index(PublicPageRequest $request, GetPublicProfilePageAction $action): View
    {
        $data = $action->run();

        return view('appSection@contact::index', $data + [
            'pageTitle' => 'Contact — ' . $data['profile']->full_name,
            'pageDescription' => 'Get in touch with ' . $data['profile']->full_name . '.',
        ]);
    }

    public function store(StoreContactMessageRequest $request, CreateContactMessageAction $action): RedirectResponse
    {
        $action->run($request->validated());

        return redirect()->route('site.contact')->with('success', 'Your message has been sent. Thank you for getting in touch.');
    }

    public function adminIndex(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.messages', $action->run('Messages'));
    }

    public function show(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.message', $action->run('Message', 'messages', 'show', (string) $request->route('id')));
    }
}
