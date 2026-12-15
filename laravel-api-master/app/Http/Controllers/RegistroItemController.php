<?php

namespace App\Http\Controllers;

use App\Models\RegistroItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegistroItemController extends Controller
{
    // GET /api/registro-items
    public function index(): JsonResponse
    {
        return response()->json(RegistroItem::all());
    }

    // POST /api/registro-items
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(RegistroItem::create($datos), 201);
    }

    // GET /api/registro-items/{id}
    public function show(RegistroItem $registroItem): JsonResponse
    {
        return response()->json($registroItem);
    }

    // PUT /api/registro-items/{id}
    public function update(Request $request, RegistroItem $registroItem): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $registroItem->update($datos);

        return response()->json($registroItem);
    }

    // DELETE /api/registro-items/{id}
    public function destroy(RegistroItem $registroItem): JsonResponse
    {
        $registroItem->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'registro_diario_id' => 'required|integer|exists:registros_diarios,id',
            'ejercicio_rutina_id' => 'nullable|integer|exists:ejercicios_rutina,id',
            'comida_dieta_id' => 'nullable|integer|exists:comidas_dieta,id',
            'series_completada' => 'nullable|integer|min:0',
            'completado' => 'required|boolean',
        ];
    }
}
