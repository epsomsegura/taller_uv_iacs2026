<?php

namespace App\Livewire\Product;

use App\Src\Product\Application\UseCases\ListProductsUseCase;
use Livewire\Attributes\Url;
use Livewire\Component;

class ProductIndex extends Component
{
    #[Url]
    public string $search = '';

    protected $paginationTheme = 'bootstrap';

    public function boot(ListProductsUseCase $listUseCase): void
    {
        $this->listUseCase = $listUseCase;
    }

    public function render()
    {
        $products = $this->listUseCase->execute(10);

        return view('livewire.product.product-index', [
            'products' => $products,
        ])->layout('layouts.app');
    }
}
