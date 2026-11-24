<?php

namespace App\Containers\AppSection\Resume\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Resume\Actions\ListExperiencesAction;
use App\Containers\AppSection\Resume\UI\API\Requests\ListExperiencesRequest;
use App\Containers\AppSection\Resume\Actions\FindExperienceAction;
use App\Containers\AppSection\Resume\UI\API\Requests\FindExperienceRequest;
use App\Containers\AppSection\Resume\Actions\CreateExperienceAction;
use App\Containers\AppSection\Resume\UI\API\Requests\CreateExperienceRequest;
use App\Containers\AppSection\Resume\Actions\UpdateExperienceAction;
use App\Containers\AppSection\Resume\UI\API\Requests\UpdateExperienceRequest;
use App\Containers\AppSection\Resume\Actions\DeleteExperienceAction;
use App\Containers\AppSection\Resume\UI\API\Requests\DeleteExperienceRequest;
use App\Containers\AppSection\Resume\UI\API\Transformers\ExperienceTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ExperienceController extends ApiController
{
    public function index(ListExperiencesRequest $request, ListExperiencesAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), ExperienceTransformer::class)->ok();
    }

    public function show(FindExperienceRequest $request, FindExperienceAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id')), ExperienceTransformer::class)->ok();
    }

    public function store(CreateExperienceRequest $request, CreateExperienceAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), ExperienceTransformer::class)->created();
    }

    public function update(UpdateExperienceRequest $request, UpdateExperienceAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id'), $request->validated()), ExperienceTransformer::class)->ok();
    }

    public function destroy(DeleteExperienceRequest $request, DeleteExperienceAction $action): JsonResponse
    {
        $action->run((int) $request->route('id'));

        return Response::noContent();
    }
}
