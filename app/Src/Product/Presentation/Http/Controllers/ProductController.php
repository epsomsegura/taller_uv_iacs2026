<?php

namespace App\Src\Product\Presentation\Http\Controllers;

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
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ListProductsUseCase $listUseCase,
        private readonly GetProductUseCase $getUseCase,
        private readonly CreateProductUseCase $createUseCase,
        private readonly UpdateProductUseCase $updateUseCase,
        private readonly DeleteProductUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        return view('clean-architecture.products.index');
    }

    public function create(): View
    {
        return view('clean-architecture.products.create');
    }

    public function store(StoreProductRequest $request)
    {
        $dto = CreateProductDTO::fromArray($request->validated());
        $this->createUseCase->execute($dto);

        return redirect()->route('ca.products.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    public function show(int $ca_product): View
    {
        return view('clean-architecture.products.show', [
            'product' => $this->getUseCase->execute($ca_product),
        ]);
    }

    public function edit(int $ca_product): View
    {
        return view('clean-architecture.products.edit', [
            'product' => $this->getUseCase->execute($ca_product),
        ]);
    }

    public function update(UpdateProductRequest $request, int $ca_product)
    {
        $dto = UpdateProductDTO::fromArray($request->validated());
        $this->updateUseCase->execute($ca_product, $dto);

        return redirect()->route('ca.products.show', $ca_product)
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(int $ca_product)
    {
        $this->deleteUseCase->execute($ca_product);

        return redirect()->route('ca.products.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}
