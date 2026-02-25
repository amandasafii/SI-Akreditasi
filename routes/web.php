<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KerjasamaController;

Route::get('/', function () {
    return redirect()->route('kerjasama.index');
});

// Kerjasama Routes
Route::get('/kerjasama', [KerjasamaController::class, 'index'])->name('kerjasama.index');
Route::get('/kerjasama/create', [KerjasamaController::class, 'create'])->name('kerjasama.create');
Route::post('/kerjasama', [KerjasamaController::class, 'store'])->name('kerjasama.store');
Route::get('/kerjasama/{id}/edit', [KerjasamaController::class, 'edit'])->name('kerjasama.edit');
Route::put('/kerjasama/{id}', [KerjasamaController::class, 'update'])->name('kerjasama.update');
Route::delete('/kerjasama/{id}', [KerjasamaController::class, 'destroy'])->name('kerjasama.destroy');

// Export & Download
Route::get('/kerjasama/export/word', [KerjasamaController::class, 'exportWord'])->name('kerjasama.export.word');
Route::get('/kerjasama/export/excel', [KerjasamaController::class, 'exportExcel'])->name('kerjasama.export.excel');
Route::get('/kerjasama/{id}/download', [KerjasamaController::class, 'downloadFile'])->name('kerjasama.download');