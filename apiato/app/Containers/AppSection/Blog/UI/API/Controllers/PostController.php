<?php

namespace App\Containers\AppSection\Blog\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Blog\Actions\CreatePostAction;
use App\Containers\AppSection\Blog\Actions\FindPostAction;
use App\Containers\AppSection\Blog\Actions\ListAdminPostsAction;
use App\Containers\AppSection\Blog\Actions\UpdatePostAction;
use App\Containers\AppSection\Blog\Actions\DeletePostAction;
use App\Containers\AppSection\Blog\Actions\ListPublicPostsAction;
use App\Containers\AppSection\Blog\Actions\FindPublishedPostBySlugAction;
use App\Containers\AppSection\Blog\UI\API\Requests\CreatePostRequest;
use App\Containers\AppSection\Blog\UI\API\Requests\FindPostRequest;
use App\Containers\AppSection\Blog\UI\API\Requests\ListAdminPostsRequest;
use App\Containers\AppSection\Blog\UI\API\Requests\UpdatePostRequest;
use App\Containers\AppSection\Blog\UI\API\Requests\DeletePostRequest;
use App\Containers\AppSection\Blog\UI\API\Requests\ListPublicPostsRequest;
use App\Containers\AppSection\Blog\UI\API\Requests\FindPublicPostRequest;
use App\Containers\AppSection\Blog\UI\API\Transformers\PostTransformer;
use App\Containers\AppSection\Blog\UI\API\Transformers\PostDetailTransformer;
use App\Containers\AppSection\Blog\UI\API\Transformers\AdminPostTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class PostController extends ApiController
{
    public function index(ListAdminPostsRequest $request, ListAdminPostsAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), AdminPostTransformer::class)->ok();
    }

    public function show(FindPostRequest $request, FindPostAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id')), AdminPostTransformer::class)->ok();
    }

    public function store(CreatePostRequest $request, CreatePostAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated(), (int) $request->user()->id), AdminPostTransformer::class)->created();
    }

    public function update(UpdatePostRequest $request, UpdatePostAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id'), $request->validated()), AdminPostTransformer::class)->ok();
    }

    public function destroy(DeletePostRequest $request, DeletePostAction $action): JsonResponse
    {
        $action->run((int) $request->route('id'));

        return Response::noContent();
    }

    public function publicIndex(ListPublicPostsRequest $request, ListPublicPostsAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), PostTransformer::class)->ok();
    }

    public function publicShow(FindPublicPostRequest $request, FindPublishedPostBySlugAction $action): JsonResponse
    {
        return Response::create($action->run((string) $request->route('slug')), PostDetailTransformer::class)->ok();
    }
}
