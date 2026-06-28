<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home.index');
})->name('home-page');
Route::get('/about-us', function () {
    return view('about-us.about-us');
})->name('about-us');
Route::get('/contact-us', function () {
    return view('contact-us.contact-us');
})->name('contact');




Route::get('/green-head', function(){
    return view('greentech.header');
})->name('green-head');