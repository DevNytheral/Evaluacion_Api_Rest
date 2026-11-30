<?php

namespace App\Http\Controllers;

use App\Http\Concerns\AuthorizesWithPermissions;
use App\Http\Requests\ProductoRequest;
use App\Services\ProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;

class ProductoController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions;

    public static function permissions(): array
    {
        return [
            'index'   => 'productos.read',
            'show'    => 'productos.read',
            'store'   => 'productos.create',
            'update'  => 'productos.update',
            'destroy' => 'productos.delete',
        ];
    }

    public function __construct(private ProductoService $productoService)
    {
    }

    // Traer todos los registros
    public function index(): JsonResponse
    {
        $registros = $this->productoService->getAll();

        return response()->json([
            'message' => 'Se listaron los productos correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(ProductoRequest $request): JsonResponse
    {
        $data = $request->validated();

        if (empty($data['user_id']) && auth('api')->check()) {
            $data['user_id'] = auth('api')->id();
        }

        $registro = $this->productoService->create($data);

        return response()->json([
            'message' => 'El producto se creó correctamente',
            'data' => $registro,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->productoService->getById((int) $id);

        if (! $registro) {
            return response()->json([
                'message' => 'No se encontró el producto con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'Se listó el producto correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(ProductoRequest $request, string $id): JsonResponse
    {
        $registroActualizado = $this->productoService->update((int) $id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'message' => 'No se encontró el producto con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'Se actualizó el producto correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $validar = $this->productoService->delete((int) $id);

        if (! $validar) {
            return response()->json([
                'message' => 'No se encontró el producto con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'El producto se eliminó correctamente',
        ], 200);
    }
}
