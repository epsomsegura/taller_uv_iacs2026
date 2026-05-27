<?php

namespace App\Livewire\Category;

use App\Src\Category\Application\UseCases\GetCategoryUseCase;
use Livewire\Component;

class CategoryShow extends Component
{
    public int $categoryId;

    public function render(GetCategoryUseCase $getUseCase)
    {
        $category = $getUseCase->execute($this->categoryId);

        return view('livewire.category.category-show', [
            'category' => $category,
        ])->layout('layouts.app');
    }
}
