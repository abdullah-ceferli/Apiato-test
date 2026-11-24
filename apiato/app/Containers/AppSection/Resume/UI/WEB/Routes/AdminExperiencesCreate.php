<?php

use App\Containers\AppSection\Resume\UI\WEB\Controllers\ExperienceController;
use Illuminate\Support\Facades\Route;

Route::get('admin/experiences/create', [ExperienceController::class, 'create'])->middleware(['auth:web', \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator::class, \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureSessionToken::class])->name('admin.experiences.create');
