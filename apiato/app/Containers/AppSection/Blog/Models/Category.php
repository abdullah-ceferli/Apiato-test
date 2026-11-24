<?php

namespace App\Containers\AppSection\Blog\Models;

use App\Ship\Parents\Models\Model;

final class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    protected $casts = [

    ];

    public function posts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Post::class);
    }
}
