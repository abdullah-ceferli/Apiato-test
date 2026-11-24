<?php

use App\Containers\AppSection\Authentication\UI\WEB\Controllers\LogoutController;
use Illuminate\Support\Facades\Route;

Route::post('admin/logout', LogoutController::class)->middleware('auth:web')->name('logout');
