<?php

use App\Containers\AppSection\Resume\UI\API\Controllers\ExperienceController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::delete('admin/experiences/{id}', [ExperienceController::class, 'destroy'])
    ->whereNumber('id')
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.experiences.destroy');
