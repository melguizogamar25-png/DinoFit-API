<?php

namespace App\Http\Controllers;

use App\Models\Rutina;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RutinaController extends Controller
{
    // GET /api/rutinas
    public function index(): JsonResponse
    {
        return response()->json(Rutina::all());
    }

    // POST /api/rutinas
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(Rutina::create($datos), 201);
    }

    // GET /api/rutinas/{id}
    public function show(Rutina $rutina): JsonResponse
    {
        return response()->json($rutina);
    }

    // PUT /api/rutinas/{id}
    public function update(Request $request, Rutina $rutina): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $rutina->update($datos);

        return response()->json($rutina);
    }

    // DELETE /api/rutinas/{id}
    public function destroy(Rutina $rutina): JsonResponse
    {
        $rutina->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'cliente_id' => 'required|integer|exists:usuarios,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ];
    }
}
