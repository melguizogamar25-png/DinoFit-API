<?php

namespace App\Http\Controllers;

use App\Models\FotoProgreso;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FotoProgresoController extends Controller
{
    // GET /api/fotos-progreso
    public function index(): JsonResponse
    {
        return response()->json(FotoProgreso::all());
    }

    // POST /api/fotos-progreso
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(FotoProgreso::create($datos), 201);
    }

    // GET /api/fotos-progreso/{id}
    public function show(FotoProgreso $fotoProgreso): JsonResponse
    {
        return response()->json($fotoProgreso);
    }

    // PUT /api/fotos-progreso/{id}
    public function update(Request $request, FotoProgreso $fotoProgreso): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $fotoProgreso->update($datos);

        return response()->json($fotoProgreso);
    }

    // DELETE /api/fotos-progreso/{id}
    public function destroy(FotoProgreso $fotoProgreso): JsonResponse
    {
        $fotoProgreso->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'cliente_id' => 'required|integer|exists:usuarios,id',
            'fecha' => 'required|date',
            'semana' => 'required|integer|min:1',
            'url' => 'required|string|max:2048',
        ];
    }
}
