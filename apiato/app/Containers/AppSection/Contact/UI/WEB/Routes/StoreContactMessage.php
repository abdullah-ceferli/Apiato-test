<?php

use App\Containers\AppSection\Contact\UI\WEB\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
