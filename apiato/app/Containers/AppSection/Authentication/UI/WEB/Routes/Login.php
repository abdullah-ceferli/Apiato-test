<?php

use App\Containers\AppSection\Authentication\UI\WEB\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::post('admin/login', LoginController::class)
    ->middleware(['guest:web', 'throttle:10,1'])->name('login');
