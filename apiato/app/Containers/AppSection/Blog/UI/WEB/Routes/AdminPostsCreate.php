<?php

use App\Containers\AppSection\Blog\UI\WEB\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('admin/posts/create', [PostController::class, 'create'])->middleware(['auth:web', \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator::class, \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureSessionToken::class])->name('admin.posts.create');
