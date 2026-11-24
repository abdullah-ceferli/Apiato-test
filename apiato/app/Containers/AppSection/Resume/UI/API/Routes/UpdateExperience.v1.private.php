<?php

use App\Containers\AppSection\Resume\UI\API\Controllers\ExperienceController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::patch('admin/experiences/{id}', [ExperienceController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.experiences.update');
