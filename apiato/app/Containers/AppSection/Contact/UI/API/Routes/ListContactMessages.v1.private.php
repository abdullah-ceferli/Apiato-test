<?php

use App\Containers\AppSection\Contact\UI\API\Controllers\ContactMessageController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::get('admin/messages', [ContactMessageController::class, 'index'])
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.messages.index');
