<?php

use App\Containers\AppSection\Blog\UI\API\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('blog/categories', [CategoryController::class, 'publicIndex'])->name('api.blog.categories.index');
