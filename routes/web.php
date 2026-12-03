<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::controller(ProfileController::class)->group(function () {
    Route::get('/', 'hanggara')->name('profiles.home');
    Route::get('/hanggara', 'hanggara')->name('profiles.hanggara');
    Route::get('/gekya', 'gekya')->name('profiles.gekya');
    Route::get('/anonim', 'anonim')->name('profiles.anonim');
});
