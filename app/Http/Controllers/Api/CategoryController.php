<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(
 *     name="Categories",
 *     description="Operaciones relacionadas con categorías"
 * )
 */
class CategoryController extends Controller
{
    /**
     * @OA\Get(
     *     path="/categories",
     *     operationId="getCategories",
     *     tags={"Categories"},
     *     summary="Obtener lista de categorías",
     *     @OA\Response(response=200, description="Lista de categorías obtenida")
     * )
     */
    public function index(): JsonResponse
    {
        $categories = Category::with('products')->paginate(10);
        return response()->json($categories);
    }

    /**
     * @OA\Post(path="/categories", operationId="storeCategory", tags={"Categories"}, summary="Crear categoría",
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *         required={"name", "slug"},
     *         @OA\Property(property="name", type="string", example="Electrónica"),
     *         @OA\Property(property="slug", type="string", example="electronica")
     *     )),
     *     @OA\Response(response=201, description="Categoría creada")
     * )
     */
    public function store(StoreCategoryRequest $request): JsonResponse
    {
        abort_if(!$request->user()->can('categories.create'), 403);
        $category = Category::create($request->validated());
        return response()->json($category, 201);
    }

    /**
     * @OA\Get(path="/categories/{id}", operationId="getCategory", tags={"Categories"}, summary="Obtener categoría",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Categoría obtenida")
     * )
     */
    public function show(Category $category): JsonResponse
    {
        $category->load('products');
        return response()->json($category);
    }

    /**
     * @OA\Put(path="/categories/{id}", operationId="updateCategory", tags={"Categories"}, summary="Actualizar categoría",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *         @OA\Property(property="name", type="string"),
     *         @OA\Property(property="slug", type="string")
     *     )),
     *     @OA\Response(response=200, description="Categoría actualizada")
     * )
     */
    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        abort_if(!$request->user()->can('categories.update'), 403);
        $category->update($request->validated());
        return response()->json($category, 200);
    }

    /**
     * @OA\Delete(path="/categories/{id}", operationId="deleteCategory", tags={"Categories"}, summary="Eliminar categoría",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Categoría eliminada")
     * )
     */
    public function destroy(Category $category): JsonResponse
    {
        abort_if(!auth()->user()->can('categories.delete'), 403);
        $category->delete();
        return response()->json(null, 204);
    }
}
