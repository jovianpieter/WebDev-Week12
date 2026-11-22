<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about',[AboutController::class,'HalAbout']);

Route::get('/blog',[BlogController::class,'HalBlog']);

Route::get('/contact',[ContactController::class,'HalContact']);