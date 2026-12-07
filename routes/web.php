<?php

use App\Http\Controllers\HanggaraController;
use App\Http\Controllers\GekyaController;
use App\Http\Controllers\AnonimController;
use Illuminate\Support\Facades\Route;

<<<<<<< HEAD
Route::controller(ProfileController::class)->group(function () {
    Route::get('/', 'hanggara')->name('profiles.home');
    Route::get('/hanggara', 'hanggara')->name('profiles.hanggara');
    Route::get('/gekya', 'gekya')->name('profiles.gekya');
    Route::get('/anonim', 'anonim')->name('profiles.anonim');
});
=======
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hanggara', [HanggaraController::class, 'index'])->name('profiles.hanggara');
Route::get('/gekya', [GekyaController::class, 'index'])->name('profiles.gekya');
Route::post('/gekya', [GekyaController::class, 'store'])->name('profiles.gekya.store');
Route::put('/gekya/{gekya}', [GekyaController::class, 'update'])->name('profiles.gekya.update');
Route::delete('/gekya/{gekya}', [GekyaController::class, 'destroy'])->name('profiles.gekya.destroy');
Route::get('/anonim', [AnonimController::class, 'index'])->name('profiles.anonim');
>>>>>>> 02d07eccdb8f44ba5b5e7409321def18ecfd61ff
