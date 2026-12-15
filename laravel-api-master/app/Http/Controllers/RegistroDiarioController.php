<?php

namespace App\Http\Controllers;

use App\Models\RegistroDiario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegistroDiarioController extends Controller
{
    // GET /api/registros-diarios
    public function index(): JsonResponse
    {
        return response()->json(RegistroDiario::all());
    }

    // POST /api/registros-diarios
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(RegistroDiario::create($datos), 201);
    }

    // GET /api/registros-diarios/{id}
    public function show(RegistroDiario $registroDiario): JsonResponse
    {
        return response()->json($registroDiario);
    }

    // PUT /api/registros-diarios/{id}
    public function update(Request $request, RegistroDiario $registroDiario): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $registroDiario->update($datos);

        return response()->json($registroDiario);
    }

    // DELETE /api/registros-diarios/{id}
    public function destroy(RegistroDiario $registroDiario): JsonResponse
    {
        $registroDiario->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'cliente_id' => 'required|integer|exists:usuarios,id',
            'fecha' => 'required|date',
            'cerrado' => 'required|boolean',
        ];
    }
}
