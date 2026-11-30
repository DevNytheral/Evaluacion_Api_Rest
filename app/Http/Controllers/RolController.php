<?php

namespace App\Http\Controllers;

use App\Http\Concerns\AuthorizesWithPermissions;
use App\Http\Requests\RolRequest;
use App\Services\RolService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;

class RolController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions;

    public static function permissions(): array
    {
        return [
            'index'   => 'roles.read',
            'show'    => 'roles.read',
            'store'   => 'roles.create',
            'update'  => 'roles.update',
            'destroy' => 'roles.delete',
        ];
    }

    public function __construct(private RolService $rolService)
    {
    }

    public function index(): JsonResponse
    {
        $registros = $this->rolService->getAll();

        return response()->json([
            'message' => 'Se listaron los roles correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(RolRequest $request): JsonResponse
    {
        $registroRol = $this->rolService->create($request->validated());

        return response()->json([
            'message' => 'El rol se creó correctamente',
            'datosRegistrados' => $registroRol,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->rolService->getById((int) $id);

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

    public function update(RolRequest $request, string $id): JsonResponse
    {
        $registroActualizado = $this->rolService->update((int) $id, $request->validated());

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

    public function destroy(string $id): JsonResponse
    {
        $validar = $this->rolService->delete((int) $id);

        if (! $validar) {
            return response()->json([
                'message' => 'No se encontró el registro con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'El rol se eliminó correctamente',
        ], 200);
    }
}
