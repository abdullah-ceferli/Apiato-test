<?php

use App\Containers\AppSection\Resume\UI\API\Controllers\SkillController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::get('admin/skills', [SkillController::class, 'index'])
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.skills.index');
