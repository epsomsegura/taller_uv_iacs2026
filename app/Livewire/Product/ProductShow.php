<?php

namespace App\Livewire\Product;

use App\Src\Product\Application\UseCases\GetProductUseCase;
use Livewire\Component;

class ProductShow extends Component
{
    public int $productId;

    public function render(GetProductUseCase $getUseCase)
    {
        $product = $getUseCase->execute($this->productId);

        return view('livewire.product.product-show', [
            'product' => $product,
        ])->layout('layouts.app');
    }
}
