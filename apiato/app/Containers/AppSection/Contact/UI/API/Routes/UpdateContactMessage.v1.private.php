<?php

use App\Containers\AppSection\Contact\UI\API\Controllers\ContactMessageController;
use App\Containers\AppSection\Authentication\UI\WEB\Middleware\EnsureAdministrator;
use Illuminate\Support\Facades\Route;

Route::patch('admin/messages/{id}', [ContactMessageController::class, 'update'])
    ->whereNumber('id')
    ->middleware(['auth:api', EnsureAdministrator::class])->name('api.admin.messages.update');
