<?php

namespace App\Livewire\Category;

use App\Src\Category\Application\DTOs\CreateCategoryDTO;
use App\Src\Category\Application\UseCases\CreateCategoryUseCase;
use Livewire\Component;

class CategoryCreate extends Component
{
    public string $name = '';
    public string $slug = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|unique:categories|max:255',
    ];

    protected $messages = [
        'name.required' => 'El nombre de la categoría es obligatorio.',
        'slug.required' => 'El slug es obligatorio.',
        'slug.unique' => 'Este slug ya existe.',
    ];

    public function save(CreateCategoryUseCase $createUseCase)
    {
        $this->validate();

        $dto = new CreateCategoryDTO(
            name: $this->name,
            slug: $this->slug,
        );

        $createUseCase->execute($dto);

        return redirect()->route('ca.categories.index')
            ->with('success', 'Categoría creada exitosamente.');
    }

    public function render()
    {
        return view('livewire.category.category-create')->layout('layouts.app');
    }
}
