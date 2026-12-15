<?php

namespace App\Http\Controllers;

use App\Models\Mensaje;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MensajeController extends Controller
{
    // GET /api/mensajes
    public function index(): JsonResponse
    {
        return response()->json(Mensaje::all());
    }

    // POST /api/mensajes
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(Mensaje::create($datos), 201);
    }

    // GET /api/mensajes/{id}
    public function show(Mensaje $mensaje): JsonResponse
    {
        return response()->json($mensaje);
    }

    // PUT /api/mensajes/{id}
    public function update(Request $request, Mensaje $mensaje): JsonResponse
    {
        $datos = $request->validate($this->reglas());
        $mensaje->update($datos);

        return response()->json($mensaje);
    }

    // DELETE /api/mensajes/{id}
    public function destroy(Mensaje $mensaje): JsonResponse
    {
        $mensaje->delete();

        return response()->json(null, 204);
    }

    private function reglas(): array
    {
        return [
            'cliente_id' => 'required|integer|exists:usuarios,id',
            'contenido' => 'required|string',
            'fecha_envio' => 'required|date',
            'leido' => 'required|boolean',
            'de_entrenador' => 'required|boolean',
        ];
    }
}
