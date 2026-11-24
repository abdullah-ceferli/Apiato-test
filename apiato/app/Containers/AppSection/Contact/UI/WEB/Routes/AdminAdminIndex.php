<?php

use App\Containers\AppSection\Contact\UI\WEB\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('admin/messages', [ContactController::class, 'adminIndex'])->middleware(['auth:web', \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator::class, \App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureSessionToken::class])->name('admin.messages.list');
