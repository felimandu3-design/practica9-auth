<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Ruta de perfil protegida con el middleware auth
Route::middleware('auth')->group(function () {
    Route::get('/perfil', function () {
        return view('perfil', ['user' => auth()->user()]);
    })->name('profile.edit');
});
// Ruta de escape obligatoria
Route::get('/movil', function () {
    return "Bienvenido a la versión móvil optimizada.";
});

// Aplicamos el middleware 'solo.celular' a estas 3 rutas del sistema
Route::middleware(['solo.celular'])->group(function () {
    Route::get('/noticias', function () { return "Sección de noticias"; });
    Route::get('/contacto', function () { return "Formulario de contacto"; });
    Route::get('/ayuda', function () { return "Centro de ayuda"; });
});
require __DIR__.'/auth.php';