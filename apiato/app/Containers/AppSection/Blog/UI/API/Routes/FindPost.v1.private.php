<?php

use App\Containers\AppSection\Blog\UI\API\Controllers\PostController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::get('admin/posts/{id}', [PostController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.posts.show');
