<?php

namespace App\Containers\AppSection\Blog\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Blog\Actions\ListCategoriesAction;
use App\Containers\AppSection\Blog\UI\API\Requests\ListCategoriesRequest;
use App\Containers\AppSection\Blog\Actions\FindCategoryAction;
use App\Containers\AppSection\Blog\UI\API\Requests\FindCategoryRequest;
use App\Containers\AppSection\Blog\Actions\CreateCategoryAction;
use App\Containers\AppSection\Blog\UI\API\Requests\CreateCategoryRequest;
use App\Containers\AppSection\Blog\Actions\UpdateCategoryAction;
use App\Containers\AppSection\Blog\UI\API\Requests\UpdateCategoryRequest;
use App\Containers\AppSection\Blog\Actions\DeleteCategoryAction;
use App\Containers\AppSection\Blog\UI\API\Requests\DeleteCategoryRequest;
use App\Containers\AppSection\Blog\UI\API\Transformers\CategoryTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class CategoryController extends ApiController
{
    public function publicIndex(\App\Ship\Requests\PublicPageRequest $request, \App\Containers\AppSection\Blog\Actions\ListPublicCategoriesAction $action): JsonResponse
    {
        return Response::create($action->run(), CategoryTransformer::class)->ok();
    }

    public function index(ListCategoriesRequest $request, ListCategoriesAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), CategoryTransformer::class)->ok();
    }

    public function show(FindCategoryRequest $request, FindCategoryAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id')), CategoryTransformer::class)->ok();
    }

    public function store(CreateCategoryRequest $request, CreateCategoryAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), CategoryTransformer::class)->created();
    }

    public function update(UpdateCategoryRequest $request, UpdateCategoryAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id'), $request->validated()), CategoryTransformer::class)->ok();
    }

    public function destroy(DeleteCategoryRequest $request, DeleteCategoryAction $action): JsonResponse
    {
        $action->run((int) $request->route('id'));

        return Response::noContent();
    }
}
