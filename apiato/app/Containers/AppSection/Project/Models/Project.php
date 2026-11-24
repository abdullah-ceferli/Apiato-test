<?php

namespace App\Containers\AppSection\Project\Models;

use App\Ship\Parents\Models\Model;

final class Project extends Model
{
    protected $fillable = ['title', 'slug', 'summary', 'description', 'cover_image', 'technologies', 'github_url', 'demo_url', 'is_published', 'is_featured', 'sort_order'];

    protected $casts = [
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'technologies' => 'array',
        'sort_order' => 'integer',
    ];

    protected function coverImageUrl(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::get(
            fn (): string => $this->cover_image
                ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->cover_image)
                : asset('assets/images/travelista/blog-home-img/feature-img2.jpg'),
        );
    }
}
