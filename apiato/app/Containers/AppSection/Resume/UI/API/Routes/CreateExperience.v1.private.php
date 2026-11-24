<?php

use App\Containers\AppSection\Resume\UI\API\Controllers\ExperienceController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::post('admin/experiences', [ExperienceController::class, 'store'])
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.experiences.store');
