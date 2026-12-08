<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Aprendiz;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\AdminSolicitudController;


Route::get('/', [AdminSolicitudController::class, 'index'])->name('pagina');
// O si entras por /pagina:
Route::get('/pagina', [AdminSolicitudController::class, 'index'])->name('pagina');
// interfaz de inicio de sesión
Route::get('/login', function () {
    return view('LandingPage.login'); // o la vista que corresponda
})->name('login');
// interfaz registro de usuarios
Route::get('/registro', function () {
    return view('LandingPage.registro'); // o la vista que corresponda
})->name('registro');

Route::get('/olvido-contraseña', function () {
    return view('LandingPage.olvido'); // o la vista que corresponda
})->name('olvido-contraseña');

Route::get('/Pagina-principal', [AdminSolicitudController::class, 'index'])->name('pagina');

// Ruta para los botones de Aprobar/Denegar
Route::post('/admin/solicitudes/{id}/estado', [AdminSolicitudController::class, 'cambiarEstado'])->name('admin.solicitudes.estado');

// Opción directa retornando la vista
Route::get('/iniciar-sesion', function () {
    return view('IniciarSesion.iniciarSesion');
})->name('login.view');

Route::get('/panel-administrador', function () {
    return view('dashboard');
})->name('panel-administrador');

Route::get('/Formulario-Alimentario', function () {
    return view('FormularioAlimentacion');
})->name('formulario.alimentario');

Route::get('/Formulario-Monetario', function () {
    return view('FormularioMonetario');
})->name('formulario.monetario');

Route::get('/Formulario-Transporte', function () {
    return view('FormularioTransporte');
})->name('formulario.transporte');

Route::get('/admin/solicitudes', [App\Http\Controllers\AdminSolicitudController::class, 'index'])->name('admin.solicitudes.index');

Route::post('/admin/solicitudes/{id}/estado', [App\Http\Controllers\AdminSolicitudController::class, 'cambiarEstado'])->name('admin.solicitudes.estado');

Route::get('/personas', [PersonaController::class, 'mostrar']);

Route::view('/aprendices/crear', 'aprendices.formulario');

Route::post('/aprendices', [PersonaController::class, 'presentar']);

Route::get('/aprendices', [PersonaController::class, 'listar']);

Route::get('/aprendices/{id}/editar', [PersonaController::class, 'editar'])
    ->whereNumber('id');

Route::put('/aprendices/{id}', [PersonaController::class, 'actualizar'])
    ->whereNumber('id');
Route::post('/registro', [RegistroController::class, 'store'])->name('AlmacenarRegistro');

Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('VerificarLogin');

Route::post('/formulario-alimentacion', [App\Http\Controllers\FormularioAlimentacionController::class, 'store'])->name('formulario.alimentacion.store');

Route::post('/formulario-monetario', [App\Http\Controllers\FormularioMonetarioController::class, 'store'])->name('formulario.monetario.store');

Route::post('/formulario-transporte', [App\Http\Controllers\FormularioTransporteController::class, 'store'])->name('formulario.transporte.store');