<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Controllers;

use App\Containers\AppSection\Blog\Actions\FindPublishedPostBySlugAction;
use App\Containers\AppSection\Profile\Actions\GetPublicProfilePageAction;
use App\Ship\Actions\PrepareAdminPageAction;
use App\Ship\Parents\Controllers\WebController;
use App\Ship\Requests\AdminReadRequest;
use App\Ship\Requests\PublicPageRequest;
use Illuminate\Contracts\View\View;

final class PostController extends WebController
{
    public function publicIndex(PublicPageRequest $request, GetPublicProfilePageAction $action): View
    {
        $data = $action->run();

        return view('appSection@blog::index', $data + [
            'pageTitle' => 'Blog — ' . $data['profile']->full_name,
            'pageDescription' => 'Articles and notes by ' . $data['profile']->full_name . '.',
        ]);
    }

    public function publicShow(PublicPageRequest $request, FindPublishedPostBySlugAction $action, GetPublicProfilePageAction $profile): View
    {
        $post = $action->run((string) $request->route('slug'));
        $data = $profile->run();

        return view('appSection@blog::show', $data + [
            'pageTitle' => $post->title . ' — ' . $data['profile']->full_name,
            'pageDescription' => $post->excerpt,
            'slug' => $post->slug,
        ]);
    }

    public function adminIndex(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('Blog posts', 'posts'));
    }

    public function create(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('New post', 'posts', 'create'));
    }

    public function edit(AdminReadRequest $request, PrepareAdminPageAction $action): View
    {
        return view('ship::admin.resource', $action->run('Edit post', 'posts', 'edit', (string) $request->route('id')));
    }
}
