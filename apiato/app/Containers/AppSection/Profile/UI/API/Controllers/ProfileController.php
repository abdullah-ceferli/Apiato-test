<?php

namespace App\Containers\AppSection\Profile\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Profile\Actions\FindProfileAction;
use App\Containers\AppSection\Profile\Actions\UpdateProfileAction;
use App\Containers\AppSection\Profile\Actions\GetDashboardAction;
use App\Containers\AppSection\Profile\UI\API\Requests\FindProfileRequest;
use App\Containers\AppSection\Profile\UI\API\Requests\UpdateProfileRequest;
use App\Containers\AppSection\Profile\UI\API\Requests\GetDashboardRequest;
use App\Containers\AppSection\Profile\UI\API\Transformers\ProfileTransformer;
use App\Containers\AppSection\Profile\UI\API\Transformers\DashboardTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ProfileController extends ApiController
{
    public function show(FindProfileRequest $request, FindProfileAction $action): JsonResponse
    {
        return Response::create($action->run(), ProfileTransformer::class)->ok();
    }

    public function update(UpdateProfileRequest $request, UpdateProfileAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), ProfileTransformer::class)->ok();
    }

    public function dashboard(GetDashboardRequest $request, GetDashboardAction $action): JsonResponse
    {
        return Response::create($action->run(), DashboardTransformer::class)->ok();
    }
}
