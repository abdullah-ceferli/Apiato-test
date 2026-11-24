<?php

use App\Containers\AppSection\Blog\UI\API\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('blog/posts', [PostController::class, 'publicIndex'])->name('api.blog.posts.publicIndex');
