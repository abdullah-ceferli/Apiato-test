<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Resume\Tasks\ListOrderedSkillsTask;
use App\Containers\AppSection\Resume\Tasks\ListOrderedExperiencesTask;
use App\Containers\AppSection\Resume\UI\API\Transformers\SkillTransformer;
use App\Containers\AppSection\Resume\UI\API\Transformers\ExperienceTransformer;
use App\Ship\Parents\Actions\Action;

final class GetAboutPageAction extends Action
{
    public function __construct(
        private readonly GetPublicProfilePageAction $profile,
        private readonly ListOrderedSkillsTask $skills,
        private readonly ListOrderedExperiencesTask $experiences,
        private readonly SkillTransformer $skillTransformer,
        private readonly ExperienceTransformer $experienceTransformer,
    ) {
    }

    public function run(): array
    {
        $data = $this->profile->run();
        $data['siteData']['skills'] = $this->skills->run()->map(fn ($skill) => $this->skillTransformer->transform($skill))->all();
        $data['siteData']['experiences'] = $this->experiences->run()->map(fn ($experience) => $this->experienceTransformer->transform($experience))->all();

        return $data;
    }
}
