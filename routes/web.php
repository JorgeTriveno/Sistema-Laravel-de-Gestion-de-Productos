<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductoController; // <-- Añadimos tu controlador de productos
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // 🔐 METEMOS EL CRUD DE PRODUCTOS AQUÍ ADENTRO PARA PROTEGERLO
    Route::resource('productos', ProductoController::class);
});

require __DIR__.'/auth.php';