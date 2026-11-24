<?php

use App\Containers\AppSection\Contact\UI\WEB\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('contact', [ContactController::class, 'index'])->name('site.contact');
