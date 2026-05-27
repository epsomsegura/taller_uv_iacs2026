<?php

/**
 * @OA\Tag(
 *     name="Products (Clean Architecture)",
 *     description="Operaciones relacionadas con productos usando Clean Architecture"
 * )
 */

namespace App\Src\Product\Presentation\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Src\Product\Application\DTOs\CreateProductDTO;
use App\Src\Product\Application\DTOs\UpdateProductDTO;
use App\Src\Product\Application\UseCases\CreateProductUseCase;
use App\Src\Product\Application\UseCases\DeleteProductUseCase;
use App\Src\Product\Application\UseCases\GetProductUseCase;
use App\Src\Product\Application\UseCases\ListProductsUseCase;
use App\Src\Product\Application\UseCases\UpdateProductUseCase;
use App\Src\Product\Presentation\Http\FormRequests\StoreProductRequest;
use App\Src\Product\Presentation\Http\FormRequests\UpdateProductRequest;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    public function __construct(
        private readonly ListProductsUseCase $listUseCase,
        private readonly GetProductUseCase $getUseCase,
        private readonly CreateProductUseCase $createUseCase,
        private readonly UpdateProductUseCase $updateUseCase,
        private readonly DeleteProductUseCase $deleteUseCase,
    ) {}

    public function index(): JsonResponse
    {
        $paginator = $this->listUseCase->execute(10);

        return response()->json($paginator);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $dto = CreateProductDTO::fromArray($request->validated());
        $product = $this->createUseCase->execute($dto);

        return response()->json($product->toArray(), 201);
    }

    public function show(int $ca_product): JsonResponse
    {
        $product = $this->getUseCase->execute($ca_product);

        return response()->json($product->toArray());
    }

    public function update(UpdateProductRequest $request, int $ca_product): JsonResponse
    {
        $dto = UpdateProductDTO::fromArray($request->validated());
        $product = $this->updateUseCase->execute($ca_product, $dto);

        return response()->json($product->toArray());
    }

    public function destroy(int $ca_product): JsonResponse
    {
        $this->deleteUseCase->execute($ca_product);

        return response()->json(null, 204);
    }
}
