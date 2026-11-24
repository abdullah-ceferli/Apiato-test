<?php

use App\Containers\AppSection\Blog\UI\API\Controllers\PostController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::get('admin/posts', [PostController::class, 'index'])
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.posts.index');
