<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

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
});