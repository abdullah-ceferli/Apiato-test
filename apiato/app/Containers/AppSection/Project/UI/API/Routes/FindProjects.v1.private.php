<?php

use App\Containers\AppSection\Project\UI\API\Controllers\ProjectController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::get('admin/projects/{id}', [ProjectController::class, 'show'])
    ->whereNumber('id')
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.projects.show');
