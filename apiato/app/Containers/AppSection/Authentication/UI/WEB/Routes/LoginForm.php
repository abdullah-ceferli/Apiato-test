<?php

use App\Containers\AppSection\Authentication\UI\WEB\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('admin/login', [LoginController::class, 'showForm'])->middleware('guest:web')->name('login.form');
