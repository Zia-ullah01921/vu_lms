<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home','App\Http\Controllers\homeController@home')->name('home.page');
Route::get('home/lectureup','App\Http\Controllers\lectureupController@lectureup')->name('lectureup');
Route::post('home/lecture/save','App\Http\Controllers\lectureupController@lectureSave')->name('lecturesave');