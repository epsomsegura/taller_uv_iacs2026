<?php

/**
 * @OA\Tag(
 *     name="Providers (Clean Architecture)",
 *     description="Operaciones relacionadas con proveedores usando Clean Architecture"
 * )
 */

namespace App\Src\Provider\Presentation\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Src\Provider\Application\DTOs\CreateProviderDTO;
use App\Src\Provider\Application\DTOs\UpdateProviderDTO;
use App\Src\Provider\Application\UseCases\CreateProviderUseCase;
use App\Src\Provider\Application\UseCases\DeleteProviderUseCase;
use App\Src\Provider\Application\UseCases\GetProviderUseCase;
use App\Src\Provider\Application\UseCases\ListProvidersUseCase;
use App\Src\Provider\Application\UseCases\UpdateProviderUseCase;
use App\Src\Provider\Presentation\Http\FormRequests\StoreProviderRequest;
use App\Src\Provider\Presentation\Http\FormRequests\UpdateProviderRequest;
use Illuminate\Http\JsonResponse;

class ProviderApiController extends Controller
{
    public function __construct(
        private readonly ListProvidersUseCase $listUseCase,
        private readonly GetProviderUseCase $getUseCase,
        private readonly CreateProviderUseCase $createUseCase,
        private readonly UpdateProviderUseCase $updateUseCase,
        private readonly DeleteProviderUseCase $deleteUseCase,
    ) {}

    /**
     * @OA\Get(
     *     path="/clean-architecture/providers",
     *     operationId="getProvidersCA",
     *     tags={"Providers (Clean Architecture)"},
     *     summary="Obtener lista de proveedores (CA)",
     *     description="Retorna una lista paginada de proveedores usando Clean Architecture",
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Número de página",
     *         required=false,
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de proveedores obtenida exitosamente",
     *         @OA\JsonContent(ref="#/components/schemas/PaginatedProviders")
     *     )
     * )
     */
    public function index(): JsonResponse
    {
        $paginator = $this->listUseCase->execute(10);

        return response()->json($paginator);
    }

    /**
     * @OA\Post(
     *     path="/clean-architecture/providers",
     *     operationId="storeProviderCA",
     *     tags={"Providers (Clean Architecture)"},
     *     summary="Crear un nuevo proveedor (CA)",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Mi Empresa"),
     *             @OA\Property(property="email", type="string", format="email", example="contacto@empresa.com"),
     *             @OA\Property(property="phone", type="string", example="+1-555-0100")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Proveedor creado exitosamente",
     *         @OA\JsonContent(ref="#/components/schemas/Provider")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Errores de validación"
     *     )
     * )
     */
    public function store(StoreProviderRequest $request): JsonResponse
    {
        $dto = CreateProviderDTO::fromArray($request->validated());
        $provider = $this->createUseCase->execute($dto);

        return response()->json($provider->toArray(), 201);
    }

    /**
     * @OA\Get(
     *     path="/clean-architecture/providers/{id}",
     *     operationId="getProviderCA",
     *     tags={"Providers (Clean Architecture)"},
     *     summary="Obtener detalles de un proveedor (CA)",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del proveedor",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Detalles del proveedor",
     *         @OA\JsonContent(ref="#/components/schemas/Provider")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Proveedor no encontrado"
     *     )
     * )
     */
    public function show(int $ca_provider): JsonResponse
    {
        $provider = $this->getUseCase->execute($ca_provider);

        return response()->json($provider->toArray());
    }

    /**
     * @OA\Put(
     *     path="/clean-architecture/providers/{id}",
     *     operationId="updateProviderCA",
     *     tags={"Providers (Clean Architecture)"},
     *     summary="Actualizar un proveedor (CA)",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del proveedor",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Mi Empresa Actualizada"),
     *             @OA\Property(property="email", type="string", format="email", example="nuevo@empresa.com"),
     *             @OA\Property(property="phone", type="string", example="+1-555-0100")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Proveedor actualizado exitosamente",
     *         @OA\JsonContent(ref="#/components/schemas/Provider")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Proveedor no encontrado"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Errores de validación"
     *     )
     * )
     */
    public function update(UpdateProviderRequest $request, int $ca_provider): JsonResponse
    {
        $dto = UpdateProviderDTO::fromArray($request->validated());
        $provider = $this->updateUseCase->execute($ca_provider, $dto);

        return response()->json($provider->toArray());
    }

    /**
     * @OA\Delete(
     *     path="/clean-architecture/providers/{id}",
     *     operationId="destroyProviderCA",
     *     tags={"Providers (Clean Architecture)"},
     *     summary="Eliminar un proveedor (CA)",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del proveedor",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Proveedor eliminado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Proveedor no encontrado"
     *     )
     * )
     */
    public function destroy(int $ca_provider): JsonResponse
    {
        $this->deleteUseCase->execute($ca_provider);

        return response()->json(null, 204);
    }
}
