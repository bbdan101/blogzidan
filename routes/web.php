<?php

use Illuminate\Support\Facades\Route;


Route::view('/', 'articles.hello-world')->name('home');
Route::view('/laravel-tips', 'articles.laravel-tips')->name('laravel.tips');
Route::view('/about', 'articles.about')->name('about');
Route::view('/kegiatan-ramadan', 'articles.article1')->name('ramadan.article1');
