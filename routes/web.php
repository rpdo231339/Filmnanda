<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReservacionController;

Route::get('/', function () {
    return redirect('/acceso');
});

Route::get('/registro', [
    AuthController::class, 'registerForm'
])->name('registro');


Route::post('/registro', [
    AuthController::class, 'register'
])->name('registro.store');


Route::get('/acceso', [
    AuthController::class, 'loginForm'
])->name('acceso');


Route::post('/acceso', [
    AuthController::class, 'login'
])->name('acceso.store');


Route::post('/cerrar', [
    AuthController::class, 'logout'
])->name('cerrar');



Route::middleware(['usuario'])->group(function () {

    Route::get('/reservaciones', [
        ReservacionController::class, 'index'
        ])->name('reservaciones.index');

    Route::get('/reservaciones/create', [
        ReservacionController::class, 'create'
        ])->name('reservaciones.create');

    Route::post('/reservaciones', [
        ReservacionController::class, 'store'
        ])->name('reservaciones.store');

    Route::get('/reservaciones/{reservacion}/edit', [
        ReservacionController::class, 'edit'
        ])->name('reservaciones.edit');

    Route::put('/reservaciones/{reservacion}', [
        ReservacionController::class, 'update'
        ])->name('reservaciones.update');

    Route::delete('/reservaciones/{reservacion}', [
        ReservacionController::class, 'destroy'
        ])->name('reservaciones.destroy');

});



Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admindashboard', [
        AuthController::class, 'adminDashboard'
    ])->name('admindashboard');


    Route::get('/registroadmin', [
        AuthController::class, 'adminRegisterForm'
    ])->name('registro.admin');

    Route::post('/registroadmin', [
        AuthController::class, 'adminRegister'
    ])->name('registro.admin.store');

    Route::get('/usuarios', [
        UserController::class, 'index'
        ])->name('usuarios.index');

    Route::get('/usuarios/create', [
        UserController::class, 'create'
        ])->name('usuarios.create');

    Route::post('/usuarios', [
        UserController::class, 'store'
        ])->name('usuarios.store');
        
    Route::get('/usuarios/{usuario}/edit', [
        UserController::class, 'edit'
        ])->name('usuarios.edit');

    Route::put('/usuarios/{usuario}', [
        UserController::class, 'update'
        ])->name('usuarios.update');

    Route::delete('/usuarios/{usuario}', [
        UserController::class, 'destroy'
        ])->name('usuarios.destroy');

    Route::get('/paquetes', [
        PaqueteController::class, 'index'
        ])->name('paquetes.index');

    Route::get('/paquetes/create', [
        PaqueteController::class, 'create'
        ])->name('paquetes.create');

    Route::post('/paquetes', [
        PaqueteController::class, 'store'
        ])->name('paquetes.store');

    Route::get('/paquetes/{paquete}/edit', [
        PaqueteController::class, 'edit'
        ])->name('paquetes.edit');

    Route::put('/paquetes/{paquete}', [
        PaqueteController::class, 'update'
        ])->name('paquetes.update');
        
    Route::delete('/paquetes/{paquete}', [
        PaqueteController::class, 'destroy'
        ])->name('paquetes.destroy');

    Route::get('/admin/reservaciones', [
        ReservacionController::class, 'adminIndex'
        ])->name('reservaciones.admin');

    Route::get('/admin/reservaciones/{reservacion}/edit', [
        ReservacionController::class, 'editAdmin'
        ])->name('reservaciones.editAdmin');
        
    Route::put('/admin/reservaciones/{reservacion}', [
        ReservacionController::class, 'updateAdmin'
        ])->name('reservaciones.updateAdmin');

});