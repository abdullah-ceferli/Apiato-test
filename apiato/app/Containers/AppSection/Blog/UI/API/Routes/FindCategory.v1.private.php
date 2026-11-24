<?php

use App\Containers\AppSection\Blog\UI\API\Controllers\CategoryController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::get('admin/categories/{id}', [CategoryController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.categories.show');
