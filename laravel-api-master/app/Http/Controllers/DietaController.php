<?php

namespace App\Http\Controllers;

use App\Models\Dieta;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DietaController extends Controller
{
    // GET /api/dietas
    public function index(): JsonResponse
    {
        return response()->json(Dieta::all());
    }

    // POST /api/dietas
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(Dieta::create($datos), 201);
    }

    // GET /api/dietas/{id}
    public function show(Dieta $dieta): JsonResponse
    {
        return response()->json($dieta);
    }

    // PUT /api/dietas/{id}
    public function update(Request $request, Dieta $dieta): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $dieta->update($datos);

        return response()->json($dieta);
    }

    // DELETE /api/dietas/{id}
    public function destroy(Dieta $dieta): JsonResponse
    {
        $dieta->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'cliente_id' => 'required|integer|exists:usuarios,id',
            'nombre' => 'required|string|max:255',
            'observaciones' => 'nullable|string',
            'kcal_objetivo' => 'required|numeric|min:0',
        ];
    }
}
