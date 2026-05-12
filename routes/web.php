<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BarangController::class, 'index']);

Route::prefix('barangs')->name('barangs.')->group(function () {

    Route::post('/list', [BarangController::class, 'list'])->name('list');

    Route::get('/create', [BarangController::class, 'create'])->name('create');

    Route::post('/store', [BarangController::class, 'store'])->name('store');

    Route::get('/{id}/show', [BarangController::class, 'show'])->name('show');

    Route::get('/{id}/edit', [BarangController::class, 'edit'])->name('edit');

    Route::put('/{id}/update', [BarangController::class, 'update'])->name('update');

    Route::get('/{id}/confirm', [BarangController::class, 'confirm'])->name('confirm');

    Route::delete('/{id}/delete', [BarangController::class, 'delete'])->name('delete');

});

Route::prefix('kategoris')->name('kategoris.')->group(function () {

    Route::get('/', [KategoriController::class, 'index'])->name('index');

    Route::post('/list', [KategoriController::class, 'list'])->name('list');

    Route::get('/create', [KategoriController::class, 'create'])->name('create');

    Route::post('/store', [KategoriController::class, 'store'])->name('store');

    Route::get('/{id}/show', [KategoriController::class, 'show'])->name('show');

    Route::get('/{id}/edit', [KategoriController::class, 'edit'])->name('edit');

    Route::put('/{id}/update', [KategoriController::class, 'update'])->name('update');

    Route::get('/{id}/confirm', [KategoriController::class, 'confirm'])->name('confirm');

    Route::delete('/{id}/delete', [KategoriController::class, 'delete'])->name('delete');

});

Route::view('/help', 'help.index')->name('help');
