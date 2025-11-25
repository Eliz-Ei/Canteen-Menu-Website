<?php

use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/create', [MenuController::class, 'create'])->name('menu.create');
Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
Route::get('/menu/export', [MenuController::class, 'export'])->name('menu.export');
Route::get('/menu/export/{id}', [MenuController::class, 'exportItem'])->name('menu.export.item');
// New management routes
// Management routes
Route::get('/menu/manage', [MenuController::class, 'manage'])->name('menu.manage');
Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit'); // New edit route
Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update'); // New update route
Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');
Route::patch('/menu/{id}/restore', [MenuController::class, 'restore'])->name('menu.restore');
Route::patch('/menu/{id}/toggle-availability', [MenuController::class, 'toggleAvailability'])->name('menu.toggle-availability');