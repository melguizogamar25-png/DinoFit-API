<?php

namespace App\Http\Controllers;

use App\Models\Alimento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlimentoController extends Controller
{
    // GET /api/alimentos
    public function index(): JsonResponse
    {
        return response()->json(Alimento::all());
    }

    // POST /api/alimentos
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(Alimento::create($datos), 201);
    }

    // GET /api/alimentos/{id}
    public function show(Alimento $alimento): JsonResponse
    {
        return response()->json($alimento);
    }

    // PUT /api/alimentos/{id}
    public function update(Request $request, Alimento $alimento): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $alimento->update($datos);

        return response()->json($alimento);
    }

    // DELETE /api/alimentos/{id}
    public function destroy(Alimento $alimento): JsonResponse
    {
        $alimento->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'kcal' => 'required|numeric|min:0',
            'proteinas' => 'required|numeric|min:0',
            'carbohidratos' => 'required|numeric|min:0',
            'grasas' => 'required|numeric|min:0',
        ];
    }
}
