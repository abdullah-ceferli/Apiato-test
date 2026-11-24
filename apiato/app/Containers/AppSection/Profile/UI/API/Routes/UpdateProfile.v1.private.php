<?php

use App\Containers\AppSection\Profile\UI\API\Controllers\ProfileController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::patch('admin/profile', [ProfileController::class, 'update'])
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.profile.update');
