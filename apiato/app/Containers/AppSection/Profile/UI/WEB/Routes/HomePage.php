<?php

use App\Containers\AppSection\Profile\UI\WEB\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProfileController::class, 'home'])->name('site.home');
