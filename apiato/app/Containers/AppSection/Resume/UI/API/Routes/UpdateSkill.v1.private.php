<?php

use App\Containers\AppSection\Resume\UI\API\Controllers\SkillController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::patch('admin/skills/{id}', [SkillController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.skills.update');
