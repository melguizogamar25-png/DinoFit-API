<?php

namespace App\Http\Controllers;

use App\Models\EjercicioRutina;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EjercicioRutinaController extends Controller
{
    // GET /api/ejercicios-rutina
    public function index(): JsonResponse
    {
        return response()->json(EjercicioRutina::all());
    }

    // POST /api/ejercicios-rutina
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(EjercicioRutina::create($datos), 201);
    }

    // GET /api/ejercicios-rutina/{id}
    public function show(EjercicioRutina $ejercicioRutina): JsonResponse
    {
        return response()->json($ejercicioRutina);
    }

    // PUT /api/ejercicios-rutina/{id}
    public function update(Request $request, EjercicioRutina $ejercicioRutina): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $ejercicioRutina->update($datos);

        return response()->json($ejercicioRutina);
    }

    // DELETE /api/ejercicios-rutina/{id}
    public function destroy(EjercicioRutina $ejercicioRutina): JsonResponse
    {
        $ejercicioRutina->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'rutina_id' => 'required|integer|exists:rutinas,id',
            'ejercicio_id' => 'required|integer|exists:ejercicios,id',
            'dia' => 'required|string|max:20',
            'series' => 'required|integer|min:1',
            'repeticiones' => 'required|integer|min:1',
            'peso_objetivo' => 'nullable|numeric|min:0',
            'descanso' => 'required|max:50',
        ];
    }
}
