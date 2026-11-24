<?php

use App\Containers\AppSection\Project\UI\WEB\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('projects/{slug}', [ProjectController::class, 'publicShow'])->name('site.project');
