<?php

use App\Containers\AppSection\Project\UI\WEB\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('projects', [ProjectController::class, 'publicIndex'])->name('site.projects');
