<?php

/**
 * @OA\Tag(
 *     name="Categories (Clean Architecture)",
 *     description="Operaciones relacionadas con categorías usando Clean Architecture"
 * )
 */

namespace App\Src\Category\Presentation\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Src\Category\Application\DTOs\CreateCategoryDTO;
use App\Src\Category\Application\DTOs\UpdateCategoryDTO;
use App\Src\Category\Application\UseCases\CreateCategoryUseCase;
use App\Src\Category\Application\UseCases\DeleteCategoryUseCase;
use App\Src\Category\Application\UseCases\GetCategoryUseCase;
use App\Src\Category\Application\UseCases\ListCategoriesUseCase;
use App\Src\Category\Application\UseCases\UpdateCategoryUseCase;
use App\Src\Category\Presentation\Http\FormRequests\StoreCategoryRequest;
use App\Src\Category\Presentation\Http\FormRequests\UpdateCategoryRequest;
use Illuminate\Http\JsonResponse;

class CategoryApiController extends Controller
{
    public function __construct(
        private readonly ListCategoriesUseCase $listUseCase,
        private readonly GetCategoryUseCase $getUseCase,
        private readonly CreateCategoryUseCase $createUseCase,
        private readonly UpdateCategoryUseCase $updateUseCase,
        private readonly DeleteCategoryUseCase $deleteUseCase,
    ) {}

    public function index(): JsonResponse
    {
        $paginator = $this->listUseCase->execute(10);

        return response()->json($paginator);
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $dto = CreateCategoryDTO::fromArray($request->validated());
        $category = $this->createUseCase->execute($dto);

        return response()->json($category->toArray(), 201);
    }

    public function show(int $ca_category): JsonResponse
    {
        $category = $this->getUseCase->execute($ca_category);

        return response()->json($category->toArray());
    }

    public function update(UpdateCategoryRequest $request, int $ca_category): JsonResponse
    {
        $dto = UpdateCategoryDTO::fromArray($request->validated());
        $category = $this->updateUseCase->execute($ca_category, $dto);

        return response()->json($category->toArray());
    }

    public function destroy(int $ca_category): JsonResponse
    {
        $this->deleteUseCase->execute($ca_category);

        return response()->json(null, 204);
    }
}
