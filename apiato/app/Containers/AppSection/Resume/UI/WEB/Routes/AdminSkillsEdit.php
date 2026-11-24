<?php

use App\Containers\AppSection\Resume\UI\WEB\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::get('admin/skills/{id}/edit', [SkillController::class, 'edit'])->middleware(['auth:web', \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator::class, \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureSessionToken::class])->name('admin.skills.edit');
