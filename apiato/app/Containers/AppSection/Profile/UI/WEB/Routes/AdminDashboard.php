<?php

use App\Containers\AppSection\Profile\UI\WEB\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('admin', [ProfileController::class, 'dashboard'])->middleware(['auth:web', \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator::class, \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureSessionToken::class])->name('admin.dashboard');
