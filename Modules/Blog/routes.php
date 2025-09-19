<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\Http\Controllers\PostController;

Route::get('/', [PostController::class, 'index'])->name('blog.index');