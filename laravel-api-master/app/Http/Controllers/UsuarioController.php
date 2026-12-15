<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    // GET /api/usuarios
    public function index(): JsonResponse
    {
        return response()->json(Usuario::all());
    }

    // POST /api/usuarios
    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate($this->reglas());

        return response()->json(Usuario::create($datos), 201);
    }

    // GET /api/usuarios/{id}
    public function show(Usuario $usuario): JsonResponse
    {
        return response()->json($usuario);
    }

    // PUT /api/usuarios/{id}
    public function update(Request $request, Usuario $usuario): JsonResponse
    {
        $datos = $request->validate($this->reglas($usuario));
        $usuario->update($datos);

        return response()->json($usuario);
    }

    // DELETE /api/usuarios/{id}
    public function destroy(Usuario $usuario): JsonResponse
    {
        $usuario->delete();

        return response()->json(null, 204);
    }

    private function reglas(?Usuario $usuario = null): array
    {
        return [
            'email' => ['required', 'email', 'max:255', Rule::unique('usuarios', 'email')->ignore($usuario?->id)],
            // Al editar, la contraseña es opcional; al crear es obligatoria
            'contrasena' => [$usuario ? 'sometimes' : 'required', 'string', 'min:8'],
            'nombre' => 'required|string|max:255',
            'rol' => 'required|string|max:50',
            'telefono' => 'nullable|string|max:20',
            'entrenador_id' => 'nullable|integer|exists:usuarios,id',
            'fecha_nacimiento' => 'nullable|date',
            'genero' => 'nullable|string|max:20',
            'dni' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'codigo_postal' => 'nullable|string|max:10',
            'altura' => 'nullable|numeric|min:0',
            'nivel_actividad' => 'nullable|string|max:50',
            'tarifa' => 'nullable|numeric|min:0',
            'metodo_pago' => 'nullable|string|max:50',
        ];
    }
}
