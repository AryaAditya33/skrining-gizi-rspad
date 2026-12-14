<?php

use App\Http\Controllers\NutritionScreeningController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', fn () => redirect()->route('screenings.index'));

Route::get('/patients/lookup', [NutritionScreeningController::class, 'lookupPatient'])
    ->name('patients.lookup');

Route::prefix('screenings')->name('screenings.')->group(function () {
    Route::get('/', [NutritionScreeningController::class, 'index'])->name('index');
    Route::get('/create', [NutritionScreeningController::class, 'create'])->name('create');
    Route::post('/', [NutritionScreeningController::class, 'store'])->name('store');
    Route::patch('/{screening}/report-ttg', [NutritionScreeningController::class, 'markReported'])
        ->name('report-ttg');
    Route::get('/{screening}/print', [NutritionScreeningController::class, 'print'])
        ->name('print');
});
