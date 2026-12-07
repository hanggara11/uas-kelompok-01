<?php

use App\Http\Controllers\HanggaraController;
use App\Http\Controllers\GekyaController;
use App\Http\Controllers\AnonimController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [ProfileController::class, 'hanggara'])->name('profiles.home');

Route::get('/hanggara', [HanggaraController::class, 'index'])->name('profiles.hanggara');
Route::get('/gekya', [GekyaController::class, 'index'])->name('profiles.gekya');
Route::post('/gekya', [GekyaController::class, 'store'])->name('profiles.gekya.store');
Route::put('/gekya/{gekya}', [GekyaController::class, 'update'])->name('profiles.gekya.update');
Route::delete('/gekya/{gekya}', [GekyaController::class, 'destroy'])->name('profiles.gekya.destroy');
Route::get('/anonim', [AnonimController::class, 'index'])->name('profiles.anonim');
