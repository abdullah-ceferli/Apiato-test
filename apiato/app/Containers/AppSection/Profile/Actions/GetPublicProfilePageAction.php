<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Profile\Tasks\FindProfileTask;
use App\Containers\AppSection\Profile\UI\API\Transformers\ProfileTransformer;
use App\Ship\Parents\Actions\Action;

final class GetPublicProfilePageAction extends Action
{
    public function __construct(private readonly FindProfileTask $find, private readonly ProfileTransformer $transformer)
    {
    }

    public function run(): array
    {
        $profile = $this->find->run();

        return ['profile' => $profile, 'siteData' => ['profile' => $this->transformer->transform($profile)]];
    }
}
