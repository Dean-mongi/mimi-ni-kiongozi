<?php
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.landing')->name('landing');
Route::view('/home', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/programmes', 'pages.programmes')->name('programmes');
Route::view('/news-and-events', 'pages.news-and-events')->name('news-and-events');
Route::view('/contact', 'pages.contact')->name('contact');
