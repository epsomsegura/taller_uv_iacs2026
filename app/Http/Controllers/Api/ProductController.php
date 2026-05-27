<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(
 *     name="Products",
 *     description="Operaciones relacionadas con productos"
 * )
 */
class ProductController extends Controller
{
    /**
     * @OA\Get(
     *     path="/products",
     *     operationId="getProducts",
     *     tags={"Products"},
     *     summary="Obtener lista de productos",
     *     @OA\Response(response=200, description="Lista de productos obtenida")
     * )
     */
    public function index(): JsonResponse
    {
        $products = Product::with(['provider', 'categories'])->paginate(10);
        return response()->json($products);
    }

    /**
     * @OA\Post(path="/products", operationId="storeProduct", tags={"Products"}, summary="Crear producto",
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *         required={"name", "price", "stock", "provider_id"},
     *         @OA\Property(property="name", type="string", example="Laptop"),
     *         @OA\Property(property="description", type="string", example="Laptop de alta gama"),
     *         @OA\Property(property="price", type="number", format="float", example=999.99),
     *         @OA\Property(property="stock", type="integer", example=10),
     *         @OA\Property(property="provider_id", type="integer", example=1),
     *         @OA\Property(property="categories", type="array", @OA\Items(type="integer"), example={1,2})
     *     )),
     *     @OA\Response(response=201, description="Producto creado")
     * )
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        abort_if(!$request->user()->can('products.create'), 403);
        $product = Product::create($request->validated());

        // Sincronizar categorías
        if ($request->has('categories')) {
            $product->categories()->sync($request->input('categories', []));
        }

        $product->load(['provider', 'categories']);
        return response()->json($product, 201);
    }

    /**
     * @OA\Get(path="/products/{id}", operationId="getProduct", tags={"Products"}, summary="Obtener producto",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Producto obtenido")
     * )
     */
    public function show(Product $product): JsonResponse
    {
        $product->load(['provider', 'categories']);
        return response()->json($product);
    }

    /**
     * @OA\Put(path="/products/{id}", operationId="updateProduct", tags={"Products"}, summary="Actualizar producto",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent(
     *         @OA\Property(property="name", type="string"),
     *         @OA\Property(property="description", type="string"),
     *         @OA\Property(property="price", type="number"),
     *         @OA\Property(property="stock", type="integer"),
     *         @OA\Property(property="provider_id", type="integer"),
     *         @OA\Property(property="categories", type="array", @OA\Items(type="integer"))
     *     )),
     *     @OA\Response(response=200, description="Producto actualizado")
     * )
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        abort_if(!$request->user()->can('products.update'), 403);
        $product->update($request->validated());

        // Sincronizar categorías
        if ($request->has('categories')) {
            $product->categories()->sync($request->input('categories', []));
        }

        $product->load(['provider', 'categories']);
        return response()->json($product, 200);
    }

    /**
     * @OA\Delete(path="/products/{id}", operationId="deleteProduct", tags={"Products"}, summary="Eliminar producto",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Producto eliminado")
     * )
     */
    public function destroy(Product $product): JsonResponse
    {
        abort_if(!auth()->user()->can('products.delete'), 403);
        $product->delete();
        return response()->json(null, 204);
    }
}
