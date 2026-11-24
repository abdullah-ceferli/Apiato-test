<?php

use App\Containers\AppSection\Blog\UI\WEB\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('blog/{slug}', [PostController::class, 'publicShow'])->name('site.post');
