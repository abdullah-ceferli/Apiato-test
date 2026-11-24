<?php

use App\Containers\AppSection\Project\UI\WEB\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('admin/projects/{id}/edit', [ProjectController::class, 'edit'])->middleware(['auth:web', \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator::class, \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureSessionToken::class])->name('admin.projects.edit');
