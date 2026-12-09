<?php

use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\DiagnosisHistoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DiagnosisController::class, 'home'])->name('home');

Route::get('/diagnosa', [DiagnosisController::class, 'index'])->name('diagnosa.index');
Route::post('/diagnosa', [DiagnosisController::class, 'process'])->name('diagnosa.process');
Route::get('/diagnosa/hasil', [DiagnosisController::class, 'result'])->name('diagnosa.result');
Route::post('/diagnosa/simpan', [DiagnosisController::class, 'save'])->name('diagnosa.save');

Route::get('/riwayat', [DiagnosisHistoryController::class, 'index'])->name('riwayat.index');
Route::get('/riwayat/{history}', [DiagnosisHistoryController::class, 'show'])->name('riwayat.show');
Route::delete('/riwayat/{history}', [DiagnosisHistoryController::class, 'destroy'])->name('riwayat.destroy');
