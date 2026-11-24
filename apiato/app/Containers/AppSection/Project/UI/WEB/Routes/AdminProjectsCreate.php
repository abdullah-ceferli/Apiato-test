<?php

use App\Containers\AppSection\Project\UI\WEB\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('admin/projects/create', [ProjectController::class, 'create'])->middleware(['auth:web', \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator::class, \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureSessionToken::class])->name('admin.projects.create');
