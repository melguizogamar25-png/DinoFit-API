<?php
require __DIR__ . '/auth.php';

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EjercicioController;
use App\Http\Controllers\AlimentoController;
use App\Http\Controllers\RutinaController;
use App\Http\Controllers\EjercicioRutinaController;
use App\Http\Controllers\MedicionController;
use App\Http\Controllers\FotoProgresoController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\DietaController;
use App\Http\Controllers\ComidaDietaController;
use App\Http\Controllers\RegistroDiarioController;
use App\Http\Controllers\RegistroItemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

// Endpoints CRUD de DinoFit (index, store, show, update, destroy).
// De momento son públicos para poder probarlos con Postman; para protegerlos,
// metedlos dentro de Route::middleware('auth:sanctum')->group(function () { ... });
Route::apiResource('usuarios', UsuarioController::class)->parameters(['usuarios' => 'usuario']);
Route::apiResource('ejercicios', EjercicioController::class)->parameters(['ejercicios' => 'ejercicio']);
Route::apiResource('alimentos', AlimentoController::class)->parameters(['alimentos' => 'alimento']);
Route::apiResource('rutinas', RutinaController::class)->parameters(['rutinas' => 'rutina']);
Route::apiResource('ejercicios-rutina', EjercicioRutinaController::class)->parameters(['ejercicios-rutina' => 'ejercicioRutina']);
Route::apiResource('mediciones', MedicionController::class)->parameters(['mediciones' => 'medicion']);
Route::apiResource('fotos-progreso', FotoProgresoController::class)->parameters(['fotos-progreso' => 'fotoProgreso']);
Route::apiResource('mensajes', MensajeController::class)->parameters(['mensajes' => 'mensaje']);
Route::apiResource('dietas', DietaController::class)->parameters(['dietas' => 'dieta']);
Route::apiResource('comidas-dieta', ComidaDietaController::class)->parameters(['comidas-dieta' => 'comidaDieta']);
Route::apiResource('registros-diarios', RegistroDiarioController::class)->parameters(['registros-diarios' => 'registroDiario']);
Route::apiResource('registro-items', RegistroItemController::class)->parameters(['registro-items' => 'registroItem']);
