<?php

use App\Http\Controllers\AdminTicketController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\UsuarioMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $peticion) {
    if ($peticion->user()?->role === 'admin') {
        return redirect()->route('admin.tickets.index');
    }

    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'mostrarRegistro'])->name('register');
    Route::post('/register', [AuthController::class, 'registrar'])->middleware('throttle:10,1');
    Route::get('/login', [AuthController::class, 'mostrarIngreso'])->name('login');
    Route::post('/login', [AuthController::class, 'ingresar'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'salir'])->name('logout');
    Route::resource('tickets', TicketController::class)->parameters(['tickets' => 'solicitud'])
        ->middleware(UsuarioMiddleware::class);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/datos', [AdminTicketController::class, 'datos'])->name('tickets.datos');
    Route::get('/tickets/{solicitud}', [AdminTicketController::class, 'show'])->name('tickets.show');
    Route::patch('/tickets/{solicitud}/status', [AdminTicketController::class, 'actualizarEstado'])
        ->name('tickets.status');
});
