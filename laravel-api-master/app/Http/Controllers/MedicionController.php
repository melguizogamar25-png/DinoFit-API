<?php

namespace App\Http\Controllers;

use App\Models\Medicion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MedicionController extends Controller
{
    // GET /api/mediciones
    public function index(): JsonResponse
    {
        return response()->json(Medicion::all());
    }

    // POST /api/mediciones
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(Medicion::create($datos), 201);
    }

    // GET /api/mediciones/{id}
    public function show(Medicion $medicion): JsonResponse
    {
        return response()->json($medicion);
    }

    // PUT /api/mediciones/{id}
    public function update(Request $request, Medicion $medicion): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $medicion->update($datos);

        return response()->json($medicion);
    }

    // DELETE /api/mediciones/{id}
    public function destroy(Medicion $medicion): JsonResponse
    {
        $medicion->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'cliente_id' => 'required|integer|exists:usuarios,id',
            'ejercicio_id' => 'nullable|integer|exists:ejercicios,id',
            'fecha' => 'required|date',
            'tipo' => 'required|string|max:50',
            'valor' => 'required|numeric',
        ];
    }
}
