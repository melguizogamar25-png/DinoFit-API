<?php

namespace App\Http\Controllers;

use App\Models\ComidaDieta;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ComidaDietaController extends Controller
{
    // GET /api/comidas-dieta
    public function index(): JsonResponse
    {
        return response()->json(ComidaDieta::all());
    }

    // POST /api/comidas-dieta
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(ComidaDieta::create($datos), 201);
    }

    // GET /api/comidas-dieta/{id}
    public function show(ComidaDieta $comidaDieta): JsonResponse
    {
        return response()->json($comidaDieta);
    }

    // PUT /api/comidas-dieta/{id}
    public function update(Request $request, ComidaDieta $comidaDieta): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $comidaDieta->update($datos);

        return response()->json($comidaDieta);
    }

    // DELETE /api/comidas-dieta/{id}
    public function destroy(ComidaDieta $comidaDieta): JsonResponse
    {
        $comidaDieta->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'dieta_id' => 'required|integer|exists:dietas,id',
            'alimento_id' => 'required|integer|exists:alimentos,id',
            'dia' => 'required|string|max:20',
            'tipo_comida' => 'required|string|max:50',
            'cantidad' => 'required|numeric|min:0',
        ];
    }
}
