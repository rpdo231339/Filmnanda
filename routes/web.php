<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/acceso');
});

// Rutas públicas

// Ruta para regresar la vista del registro
Route::get('/registro', [
    AuthController::class, 'registerForm'
])->name('registro');

// Ruta para guardar el registro de usuario
Route::post('/registro', [
    AuthController::class, 'register'
])->name('registro.store');

// Ruta para regresar la vista del inicio de sesión
Route::get('/acceso', [
    AuthController::class, 'loginForm'
])->name('acceso');

// Ruta para iniciar sesión
Route::post('/acceso', [
    AuthController::class, 'login'
])->name('acceso.store');

// Ruta para cerrar sesión
Route::post('/cerrar', [
    AuthController::class, 'logout'
])->name('cerrar');


// Rutas protegidas para usuarios con sesión iniciada
Route::middleware(['usuario'])->group(function () {

    Route::resource('paquetes', PaqueteController::class);

});


// Rutas protegidas solo para administradores
Route::middleware(['auth', 'admin'])->group(function () {

    // Panel admin
    Route::get('/admindashboard', [
        AuthController::class, 'adminDashboard'
    ])->name('admindashboard');

    // Vista registrar admin
    Route::get('/registroadmin', [
        AuthController::class, 'adminRegisterForm'
    ])->name('registro.admin');

    // Guardar admin
    Route::post('/registroadmin', [
        AuthController::class, 'adminRegister'
    ])->name('registro.admin.store');

});