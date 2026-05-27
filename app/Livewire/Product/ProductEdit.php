<?php

namespace App\Livewire\Product;

use App\Models\Provider;
use App\Src\Product\Application\DTOs\UpdateProductDTO;
use App\Src\Product\Application\UseCases\GetProductUseCase;
use App\Src\Product\Application\UseCases\UpdateProductUseCase;
use Livewire\Component;

class ProductEdit extends Component
{
    public int $productId;
    public string $name = '';
    public string $description = '';
    public string $price = '';
    public int $stock = 0;
    public int $provider_id = 0;
    public array $categories = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'provider_id' => 'required|integer|exists:providers,id',
        'categories' => 'nullable|array',
        'categories.*' => 'integer|exists:categories,id',
    ];

    protected $messages = [
        'name.required' => 'El nombre del producto es obligatorio.',
        'price.required' => 'El precio es obligatorio.',
        'price.numeric' => 'El precio debe ser un número.',
        'stock.required' => 'La cantidad en stock es obligatoria.',
        'provider_id.required' => 'Debes seleccionar un proveedor.',
    ];

    public function mount(GetProductUseCase $getUseCase)
    {
        $product = $getUseCase->execute($this->productId);

        $this->name = $product->name;
        $this->description = $product->description ?? '';
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->provider_id = $product->provider_id;
        $this->categories = collect($product->categories)->pluck('id')->toArray();
    }

    public function save(UpdateProductUseCase $updateUseCase)
    {
        $this->validate();

        $dto = new UpdateProductDTO(
            name: $this->name,
            description: $this->description ?: null,
            price: $this->price,
            stock: $this->stock,
            provider_id: $this->provider_id,
            categories: $this->categories,
        );

        $updateUseCase->execute($this->productId, $dto);

        return redirect()->route('ca.products.show', $this->productId)
            ->with('success', 'Producto actualizado exitosamente.');
    }

    public function render()
    {
        $providers = Provider::all();

        return view('livewire.product.product-edit', [
            'providers' => $providers,
        ])->layout('layouts.app');
    }
}
