<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\usuariosController;
use App\Http\Controllers\perfumesController;
use App\Http\Controllers\carritosController;
use App\Http\Controllers\ventasController;
use App\Http\Controllers\HubController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect('/hub');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

//Hub
Route::get('/hub', [HubController::class, 'index'])->name('hub');
Route::get('/hub/{tipo}', [HubController::class, 'tipo'])->name('hub.tipo');
//Gestion de usuarios
Route::get('/usuario/perfil/{id}',[usuariosController::class, 'show'])->name('perfil');
Route::get('/usuario/perfil/{id}/edit',[usuariosController::class, 'editperfil'])->name('perfil.edit');
Route::get('/usuarios',[usuariosController::class, 'index'])->name('usuarios.index');
Route::get('/usuarios/registro',[usuariosController::class, 'create'])->name('usuarios.create');
Route::post('/usuarios/create',[usuariosController::class, 'store'])->name('usuarios.store');
Route::get('/usuarios/{id}/edit',[usuariosController::class, 'edit'])->name('usuarios.edit');
Route::put('/usuarios/{id}/up',[usuariosController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}',[usuariosController::class, 'destroy'])->name('usuarios.destroy');

//Gestion de perfumes
Route::get('/perfumes',[perfumesController::class, 'index'])->name('perfumes.index');
Route::get('/perfumes/register',[perfumesController::class, 'create'])->name('perfumes.create');
Route::post('/perfumes/create',[perfumesController::class, 'store'])->name('perfumes.store');
Route::get('/perfumes/{id}/edit',[perfumesController::class, 'edit'])->name('perfumes.edit');
Route::put('/perfumes/{id}/up',[perfumesController::class, 'update'])->name('perfumes.update');
Route::delete('/perfumes/{id}',[perfumesController::class, 'destroy'])->name('perfumes.destroy');
Route::get('/perfumes/{id}',[perfumesController::class, 'show'])->name('perfumes.show');
//Gestion de carritos
Route::get('/carrito',[carritosController::class, 'index'])->name('carrito');
Route::post('/carrito/add/{id}',[carritosController::class, 'add'])->name('carrito.add');
Route::delete('/carrito/delete/{id}',[carritosController::class, 'destroy'])->name('carrito.destroy');

//Gestion de ventas
Route::get('/usuario/pedidos/{id}',[ventasController::class, 'pedidos'])->name('usuario.pedidos');
Route::get('/ventas',[ventasController::class, 'index'])->name('ventas.index');
Route::get('/ventas/create/{id]',[ventasController::class, 'create'])->name('ventas.add');
Route::put('/ventas/createOne/{id}',[ventasController::class, 'createOne'])->name('ventas.createOne');

//Api google
use App\Http\Controllers\Auth\GoogleController;

Route::get('/login/google', [GoogleController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [GoogleController::class, 'handleGoogleCallback']);
