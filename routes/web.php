<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RekammedisController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::resource('dokter', DokterController::class);

Route::get('/pasien/create/{dokter_id}', [PasienController::class, 'create']);
Route::post('/pasien/{dokter_id}', [PasienController::class, 'store']);
Route::get('/pasien/edit/{id}', [PasienController::class, 'edit']);
Route::put('/pasien/{id}', [PasienController::class, 'update']);
Route::delete('/pasien/{id}', [PasienController::class, 'destroy']);
Route::get('pasien/{id}', [PasienController::class, 'show']);

Route::get('/rm/create/{pasien_id}', [RekammedisController::class, 'create']);
Route::post('/rm/{pasien_id}', [RekammedisController::class, 'store']);
Route::get('/rm/edit/{id}', [RekammedisController::class, 'edit']);
Route::put('/rm/{id}', [RekammedisController::class, 'update']);
Route::delete('/rm/{id}', [RekammedisController::class, 'destroy']);
