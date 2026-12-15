<?php

namespace App\Http\Controllers;

use App\Models\Ejercicio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EjercicioController extends Controller
{
    // GET /api/ejercicios
    public function index(): JsonResponse
    {
        return response()->json(Ejercicio::all());
    }

    // POST /api/ejercicios
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(Ejercicio::create($datos), 201);
    }

    // GET /api/ejercicios/{id}
    public function show(Ejercicio $ejercicio): JsonResponse
    {
        return response()->json($ejercicio);
    }

    // PUT /api/ejercicios/{id}
    public function update(Request $request, Ejercicio $ejercicio): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $ejercicio->update($datos);

        return response()->json($ejercicio);
    }

    // DELETE /api/ejercicios/{id}
    public function destroy(Ejercicio $ejercicio): JsonResponse
    {
        $ejercicio->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'grupo_muscular' => 'required|string|max:100',
        ];
    }
}
