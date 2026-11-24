<?php

namespace App\Containers\AppSection\Blog\Models;

use App\Ship\Parents\Models\Model;

final class Post extends Model
{
    protected $fillable = ['author_id', 'category_id', 'title', 'slug', 'excerpt', 'content', 'cover_image', 'is_published', 'published_at'];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'immutable_datetime',
    ];

    public function author(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Containers\AppSection\User\Models\User::class, 'author_id');
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    protected function coverImageUrl(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::get(
            fn (): string => $this->cover_image
                ? \Illuminate\Support\Facades\Storage::disk('public')->url($this->cover_image)
                : asset('assets/images/travelista/blog-home-img/feature-img2.jpg'),
        );
    }
}
