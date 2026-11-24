<?php

namespace App\Containers\AppSection\Resume\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Resume\Actions\ListSkillsAction;
use App\Containers\AppSection\Resume\UI\API\Requests\ListSkillsRequest;
use App\Containers\AppSection\Resume\Actions\FindSkillAction;
use App\Containers\AppSection\Resume\UI\API\Requests\FindSkillRequest;
use App\Containers\AppSection\Resume\Actions\CreateSkillAction;
use App\Containers\AppSection\Resume\UI\API\Requests\CreateSkillRequest;
use App\Containers\AppSection\Resume\Actions\UpdateSkillAction;
use App\Containers\AppSection\Resume\UI\API\Requests\UpdateSkillRequest;
use App\Containers\AppSection\Resume\Actions\DeleteSkillAction;
use App\Containers\AppSection\Resume\UI\API\Requests\DeleteSkillRequest;
use App\Containers\AppSection\Resume\UI\API\Transformers\SkillTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class SkillController extends ApiController
{
    public function index(ListSkillsRequest $request, ListSkillsAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), SkillTransformer::class)->ok();
    }

    public function show(FindSkillRequest $request, FindSkillAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id')), SkillTransformer::class)->ok();
    }

    public function store(CreateSkillRequest $request, CreateSkillAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), SkillTransformer::class)->created();
    }

    public function update(UpdateSkillRequest $request, UpdateSkillAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id'), $request->validated()), SkillTransformer::class)->ok();
    }

    public function destroy(DeleteSkillRequest $request, DeleteSkillAction $action): JsonResponse
    {
        $action->run((int) $request->route('id'));

        return Response::noContent();
    }
}
