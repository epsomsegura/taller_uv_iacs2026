<?php

namespace App\Livewire\Product;

use App\Models\Provider;
use App\Src\Category\Domain\Contracts\CategoryRepositoryInterface;
use App\Src\Product\Application\DTOs\CreateProductDTO;
use App\Src\Product\Application\UseCases\CreateProductUseCase;
use Livewire\Component;

class ProductCreate extends Component
{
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

    public function save(CreateProductUseCase $createUseCase)
    {
        $this->validate();

        $dto = new CreateProductDTO(
            name: $this->name,
            description: $this->description ?: null,
            price: $this->price,
            stock: $this->stock,
            provider_id: $this->provider_id,
            categories: $this->categories,
        );

        $createUseCase->execute($dto);

        return redirect()->route('ca.products.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    public function render()
    {
        $providers = Provider::all();

        return view('livewire.product.product-create', [
            'providers' => $providers,
        ])->layout('layouts.app');
    }
}
