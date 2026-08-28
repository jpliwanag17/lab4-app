<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return redirect()->route('posts.index');
});

// Registers the 7 resource routes: index, create, store, show, edit, update, destroy
Route::resource('posts', PostController::class);