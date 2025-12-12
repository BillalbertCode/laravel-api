<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Registro;
use Illuminate\Http\JsonResponse;

class RegistroController extends Controller
{
    /**
     * Obtiene TODOS los registros del usuario autenticado.
     * GET /api/registros
     */
    public function index(): JsonResponse
    {
        // Obtener el ID del usuario autenticado desde el token
        $userId = auth()->id();
        
        // Obtener solo los registros de este usuario
        $registros = Registro::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Devolver respuesta JSON
        return response()->json($registros);
    }

    /**
     * Crea un NUEVO registro asociado al usuario autenticado.
     * POST /api/registros
     */
    public function store(Request $request): JsonResponse
    {
        // 1. Validar los datos de entrada
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string'
        ]);

        // 2. Crear el registro con el user_id del usuario autenticado
        $registro = Registro::create([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'user_id' => auth()->id() // ¡IMPORTANTE! Asocia el registro al usuario
        ]);

        // 3. Devolver el nuevo registro con código 201 (Created)
        return response()->json($registro, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
