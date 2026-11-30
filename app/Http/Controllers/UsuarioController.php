<?php

namespace App\Http\Controllers;

use App\Http\Concerns\AuthorizesWithPermissions;
use App\Http\Requests\UsuarioRequest;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;

class UsuarioController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions;

    public static function permissions(): array
    {
        return [
            'index'   => 'usuarios.read',
            'show'    => 'usuarios.read',
            'store'   => 'usuarios.create',
            'update'  => 'usuarios.update',
            'destroy' => 'usuarios.delete',
        ];
    }

    public function __construct(private UsuarioService $usuarioService)
    {
    }

    // Traer todos los registros
    public function index(): JsonResponse
    {
        $registros = $this->usuarioService->getAll();

        return response()->json([
            'message' => 'Se listaron los usuarios correctamente',
            'data' => $registros,
        ], 200);
    }

    // Crear un registro
    public function store(UsuarioRequest $request): JsonResponse
    {
        $data = $request->validated();
        $registroUsuario = $this->usuarioService->create($data);

        return response()->json([
            'message' => 'El usuario se creó correctamente',
            'datosRegistrados' => $registroUsuario,
        ], 201);
    }

    // Traer un registro por id
    public function show(string $id): JsonResponse
    {
        $registro = $this->usuarioService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'message' => 'No se encontró el registro con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'Se listó el registro correctamente',
            'data' => $registro,
        ], 200);
    }

    // Actualizar un registro
    public function update(UsuarioRequest $request, string $id): JsonResponse
    {
        $data = array_filter($request->validated(), fn ($val) => ! is_null($val));
        $registroActualizado = $this->usuarioService->update((int) $id, $data);

        if (! $registroActualizado) {
            return response()->json([
                'message' => 'No se encontró el registro con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'Se actualizó el registro correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    // Eliminar un registro
    public function destroy(string $id): JsonResponse
    {
        $validar = $this->usuarioService->delete((int) $id);

        if (! $validar) {
            return response()->json([
                'message' => 'No se encontró el registro con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'El usuario se eliminó correctamente',
        ], 200);
    }
}
