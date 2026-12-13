
<?php

use App\Http\Controllers\HanggaraController;
use App\Http\Controllers\GekyaController;
use App\Http\Controllers\AnonimController;
use App\Http\Controllers\TrisnaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HanggaraController::class, 'index'])->name('profiles.home');

Route::get('/hanggara', [HanggaraController::class, 'index'])->name('profiles.hanggara');
Route::post('/hanggara', [HanggaraController::class, 'store'])->name('profiles.hanggara.store');
Route::put('/hanggara/{hanggaraProfile}', [HanggaraController::class, 'update'])->name('profiles.hanggara.update');
Route::delete('/hanggara/{hanggaraProfile}', [HanggaraController::class, 'destroy'])->name('profiles.hanggara.destroy');

Route::get('/gekya', [GekyaController::class, 'index'])->name('profiles.gekya');
Route::post('/gekya', [GekyaController::class, 'store'])->name('profiles.gekya.store');
Route::put('/gekya/{gekya}', [GekyaController::class, 'update'])->name('profiles.gekya.update');
Route::delete('/gekya/{gekya}', [GekyaController::class, 'destroy'])->name('profiles.gekya.destroy');

Route::get('/anonim', [AnonimController::class, 'index'])->name('profiles.anonim');

// ===============================
// CRUD TRISNA
// ===============================

Route::get('/trisna', [TrisnaController::class, 'index'])
    ->name('profiles.trisna');

Route::post('/trisna', [TrisnaController::class, 'store'])
    ->name('profiles.trisna.store');

Route::put('/trisna/{trisna}', [TrisnaController::class, 'update'])
    ->name('profiles.trisna.update');

Route::delete('/trisna/{trisna}', [TrisnaController::class, 'destroy'])
    ->name('profiles.trisna.destroy');
