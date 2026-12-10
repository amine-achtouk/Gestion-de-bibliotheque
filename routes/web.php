<?php

use App\Http\Controllers\CategorieController;
use App\Models\Categorie;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/contact', 'contact')->name('contact');

Route::resource('categories', CategorieController::class);