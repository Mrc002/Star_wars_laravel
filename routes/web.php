<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SwapiController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\ProfileController;

// 1. Página de Bienvenida (sin API)
Route::get('/', function () {
    return view('welcome');
});

// 2. Páginas públicas consumiendo la API
Route::get('/personajes', [SwapiController::class, 'personajes']);
Route::get('/planetas', [SwapiController::class, 'planetas']);

// 3. Módulo privado de Favoritos (Protegido por Middleware 'auth')
Route::middleware('auth')->group(function () {
    // Solo si el usuario hace Login puede ver, guardar o borrar favoritos
    Route::get('/favoritos', [FavoritoController::class, 'index'])->name('favoritos');
    Route::post('/favoritos', [FavoritoController::class, 'store']);
    Route::delete('/favoritos/{id}', [FavoritoController::class, 'destroy']);

    // Rutas de perfil por defecto de Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Interceptor del Dashboard de Breeze
Route::get('/dashboard', function () {
    return redirect('/favoritos');
})->middleware('auth')->name('dashboard');

// Carga las rutas de Login/Registro de Breeze
require __DIR__.'/auth.php';
