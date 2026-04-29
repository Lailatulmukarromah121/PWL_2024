<?php

use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\PageController;

Route::get('/greeting', [PageController::class, 'greeting']);
Route::get('/greeting', [WelcomeController::class, 'greeting']);
Route::get('/', HomeController::class);
Route::get('/about', AboutController::class);
Route::get('/articles/{id}', ArticleController::class);

Route::resource('photos', PhotoController::class);
Route::get('/greeting', function () {
    return view('blog.hello', ['name' => 'Lailatul', 'occupation' => 'Mahasiswa TI']); 
});