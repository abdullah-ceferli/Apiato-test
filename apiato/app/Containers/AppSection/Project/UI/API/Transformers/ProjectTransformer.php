<?php

namespace App\Containers\AppSection\Project\UI\API\Transformers;

use App\Containers\AppSection\Project\Models\Project;
use App\Ship\Parents\Transformers\Transformer;

final class ProjectTransformer extends Transformer
{
    public function transform(Project $project): array
    {
        return [
            'id' => $project->getKey(),
            'title' => $project->title,
            'slug' => $project->slug,
            'summary' => $project->summary,
            'description' => $project->description,
            'cover_image' => $project->cover_image_url,
            'technologies' => $project->technologies,
            'github_url' => $project->github_url,
            'demo_url' => $project->demo_url,
            'is_published' => $project->is_published,
            'is_featured' => $project->is_featured,
            'sort_order' => $project->sort_order,
        ];
    }
}
