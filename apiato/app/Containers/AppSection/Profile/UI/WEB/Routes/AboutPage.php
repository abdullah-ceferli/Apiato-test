<?php

use App\Containers\AppSection\Profile\UI\WEB\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('about', [ProfileController::class, 'about'])->name('site.about');
