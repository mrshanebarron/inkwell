<?php

use App\Http\Controllers\AppController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AppController::class, 'dashboard'])->name('dashboard');
Route::get('/articles', [AppController::class, 'articles'])->name('articles');
Route::get('/articles/create', [AppController::class, 'create'])->name('articles.create');
Route::get('/articles/{article}', [AppController::class, 'article'])->name('articles.show');
Route::get('/publish', [AppController::class, 'publish'])->name('publish');
