<?php

use App\Containers\AppSection\Blog\UI\WEB\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('admin/categories/create', [CategoryController::class, 'create'])->middleware(['auth:web', \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator::class, \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureSessionToken::class])->name('admin.categories.create');
