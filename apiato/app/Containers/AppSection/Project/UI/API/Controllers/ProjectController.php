<?php

namespace App\Containers\AppSection\Project\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Project\Actions\CreateProjectAction;
use App\Containers\AppSection\Project\Actions\FindProjectAction;
use App\Containers\AppSection\Project\Actions\ListProjectsAction;
use App\Containers\AppSection\Project\Actions\UpdateProjectAction;
use App\Containers\AppSection\Project\Actions\DeleteProjectAction;
use App\Containers\AppSection\Project\UI\API\Requests\CreateProjectRequest;
use App\Containers\AppSection\Project\UI\API\Requests\FindProjectRequest;
use App\Containers\AppSection\Project\UI\API\Requests\ListProjectsRequest;
use App\Containers\AppSection\Project\UI\API\Requests\UpdateProjectRequest;
use App\Containers\AppSection\Project\UI\API\Requests\DeleteProjectRequest;
use App\Containers\AppSection\Project\UI\API\Transformers\ProjectTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ProjectController extends ApiController
{
    public function index(ListProjectsRequest $request, ListProjectsAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), ProjectTransformer::class)->ok();
    }

    public function show(FindProjectRequest $request, FindProjectAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id')), ProjectTransformer::class)->ok();
    }

    public function store(CreateProjectRequest $request, CreateProjectAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), ProjectTransformer::class)->created();
    }

    public function update(UpdateProjectRequest $request, UpdateProjectAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id'), $request->validated()), ProjectTransformer::class)->ok();
    }

    public function destroy(DeleteProjectRequest $request, DeleteProjectAction $action): JsonResponse
    {
        $action->run((int) $request->route('id'));

        return Response::noContent();
    }
}
