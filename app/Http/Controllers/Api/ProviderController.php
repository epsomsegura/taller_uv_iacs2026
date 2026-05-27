<?php

/**
 * @OA\Info(
 *     title="Gestión de Productos API",
 *     version="1.0.0",
 *     description="API REST para gestionar proveedores, categorías y productos"
 * )
 * @OA\Server(
 *     url="http://localhost:8000/api/v1",
 *     description="Servidor de desarrollo"
 * )
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProviderRequest;
use App\Http\Requests\UpdateProviderRequest;
use App\Models\Provider;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(
 *     name="Providers",
 *     description="Operaciones relacionadas con proveedores"
 * )
 */
class ProviderController extends Controller
{
    /**
     * @OA\Get(
     *     path="/providers",
     *     operationId="getProviders",
     *     tags={"Providers"},
     *     summary="Obtener lista de proveedores",
     *     description="Retorna una lista paginada de proveedores",
     *     @OA\Response(
     *         response=200,
     *         description="Lista de proveedores obtenida exitosamente",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="data", type="array", @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Empresa XYZ"),
     *                 @OA\Property(property="email", type="string", example="contacto@empresa.com"),
     *                 @OA\Property(property="phone", type="string", example="1234567890"),
     *                 @OA\Property(property="created_at", type="string", format="date-time"),
     *                 @OA\Property(property="updated_at", type="string", format="date-time")
     *             )),
     *             @OA\Property(property="links", type="object"),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        $providers = Provider::with('products')->paginate(10);
        return response()->json($providers);
    }

    /**
     * @OA\Post(
     *     path="/providers",
     *     operationId="storeProvider",
     *     tags={"Providers"},
     *     summary="Crear un nuevo proveedor",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Mi Empresa"),
     *             @OA\Property(property="email", type="string", example="contacto@empresa.com"),
     *             @OA\Property(property="phone", type="string", example="1234567890")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Proveedor creado exitosamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer"),
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="phone", type="string")
     *         )
     *     )
     * )
     */
    public function store(StoreProviderRequest $request): JsonResponse
    {
        abort_if(!$request->user()->can('providers.create'), 403);
        $provider = Provider::create($request->validated());
        return response()->json($provider, 201);
    }

    /**
     * @OA\Get(
     *     path="/providers/{id}",
     *     operationId="getProvider",
     *     tags={"Providers"},
     *     summary="Obtener un proveedor específico",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Proveedor obtenido exitosamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer"),
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="phone", type="string"),
     *             @OA\Property(property="products", type="array", @OA\Items(type="object"))
     *         )
     *     )
     * )
     */
    public function show(Provider $provider): JsonResponse
    {
        $provider->load('products');
        return response()->json($provider);
    }

    /**
     * @OA\Put(
     *     path="/providers/{id}",
     *     operationId="updateProvider",
     *     tags={"Providers"},
     *     summary="Actualizar un proveedor",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="phone", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Proveedor actualizado exitosamente"
     *     )
     * )
     */
    public function update(UpdateProviderRequest $request, Provider $provider): JsonResponse
    {
        abort_if(!$request->user()->can('providers.update'), 403);
        $provider->update($request->validated());
        return response()->json($provider, 200);
    }

    /**
     * @OA\Delete(
     *     path="/providers/{id}",
     *     operationId="deleteProvider",
     *     tags={"Providers"},
     *     summary="Eliminar un proveedor",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Proveedor eliminado exitosamente"
     *     )
     * )
     */
    public function destroy(Provider $provider): JsonResponse
    {
        abort_if(!auth()->user()->can('providers.delete'), 403);
        $provider->delete();
        return response()->json(null, 204);
    }
}
