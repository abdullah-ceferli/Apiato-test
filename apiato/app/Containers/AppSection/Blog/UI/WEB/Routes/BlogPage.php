<?php

use App\Containers\AppSection\Blog\UI\WEB\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('blog', [PostController::class, 'publicIndex'])->name('site.blog');
