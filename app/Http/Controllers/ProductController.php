<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Provider;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $products = Product::with(['provider', 'categories'])->paginate(10);
        return view('products.index', ['products' => $products]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('products.create');
        $providers = Provider::all();
        $categories = Category::all();
        return view('products.create', [
            'providers' => $providers,
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->authorize('products.create');
        $product = Product::create($request->validated());

        // Sincronizar categorías
        if ($request->has('categories')) {
            $product->categories()->sync($request->input('categories', []));
        }

        return redirect()->route('products.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): View
    {
        $product->load(['provider', 'categories']);
        return view('products.show', ['product' => $product]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $this->authorize('products.update');
        $product->load('categories');
        $providers = Provider::all();
        $categories = Category::all();
        $selectedCategories = $product->categories->pluck('id')->toArray();

        return view('products.edit', [
            'product' => $product,
            'providers' => $providers,
            'categories' => $categories,
            'selectedCategories' => $selectedCategories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('products.update');
        $product->update($request->validated());

        // Sincronizar categorías
        if ($request->has('categories')) {
            $product->categories()->sync($request->input('categories', []));
        }

        return redirect()->route('products.show', $product)
            ->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('products.delete');
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}
