<?php

use App\Containers\AppSection\Blog\UI\API\Controllers\PostController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::patch('admin/posts/{id}', [PostController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.posts.update');
