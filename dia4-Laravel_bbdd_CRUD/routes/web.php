<?php
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/servicios', [PaginaController::class, 'servicios'])->name('servicios');
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('contacto');
Route::resource('clientes', ClienteController::class)->middleware('auth');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
