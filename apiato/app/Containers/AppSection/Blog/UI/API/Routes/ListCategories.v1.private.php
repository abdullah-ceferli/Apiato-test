<?php

use App\Containers\AppSection\Blog\UI\API\Controllers\CategoryController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::get('admin/categories', [CategoryController::class, 'index'])
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.categories.index');
