<?php

namespace App\Livewire\Category;

use App\Src\Category\Application\UseCases\ListCategoriesUseCase;
use Livewire\Attributes\Url;
use Livewire\Component;

class CategoryIndex extends Component
{
    #[Url]
    public string $search = '';

    protected $paginationTheme = 'bootstrap';

    public function boot(ListCategoriesUseCase $listUseCase): void
    {
        $this->listUseCase = $listUseCase;
    }

    public function render()
    {
        $categories = $this->listUseCase->execute(10);

        return view('livewire.category.category-index', [
            'categories' => $categories,
        ])->layout('layouts.app');
    }
}
