<?php

use App\Containers\AppSection\Blog\UI\API\Controllers\CategoryController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::patch('admin/categories/{id}', [CategoryController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.categories.update');
