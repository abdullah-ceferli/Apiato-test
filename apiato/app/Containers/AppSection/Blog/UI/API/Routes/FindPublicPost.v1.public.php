<?php

use App\Containers\AppSection\Blog\UI\API\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('blog/posts/{slug}', [PostController::class, 'publicShow'])->name('api.blog.posts.publicShow');
