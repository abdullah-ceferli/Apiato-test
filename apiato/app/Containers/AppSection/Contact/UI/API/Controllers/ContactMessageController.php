<?php

namespace App\Containers\AppSection\Contact\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Contact\Actions\ListContactMessagesAction;
use App\Containers\AppSection\Contact\UI\API\Requests\ListContactMessagesRequest;
use App\Containers\AppSection\Contact\Actions\FindContactMessageAction;
use App\Containers\AppSection\Contact\UI\API\Requests\FindContactMessageRequest;
use App\Containers\AppSection\Contact\Actions\UpdateContactMessageAction;
use App\Containers\AppSection\Contact\UI\API\Requests\UpdateContactMessageRequest;
use App\Containers\AppSection\Contact\Actions\DeleteContactMessageAction;
use App\Containers\AppSection\Contact\UI\API\Requests\DeleteContactMessageRequest;
use App\Containers\AppSection\Contact\UI\API\Transformers\ContactMessageTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ContactMessageController extends ApiController
{
    public function index(ListContactMessagesRequest $request, ListContactMessagesAction $action): JsonResponse
    {
        return Response::create($action->run($request->validated()), ContactMessageTransformer::class)->ok();
    }

    public function show(FindContactMessageRequest $request, FindContactMessageAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id')), ContactMessageTransformer::class)->ok();
    }

    public function update(UpdateContactMessageRequest $request, UpdateContactMessageAction $action): JsonResponse
    {
        return Response::create($action->run((int) $request->route('id'), $request->validated()), ContactMessageTransformer::class)->ok();
    }

    public function destroy(DeleteContactMessageRequest $request, DeleteContactMessageAction $action): JsonResponse
    {
        $action->run((int) $request->route('id'));

        return Response::noContent();
    }
}
