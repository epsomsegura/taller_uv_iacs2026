<?php

namespace App\Livewire\Category;

use App\Src\Category\Application\DTOs\UpdateCategoryDTO;
use App\Src\Category\Application\UseCases\GetCategoryUseCase;
use App\Src\Category\Application\UseCases\UpdateCategoryUseCase;
use Livewire\Component;

class CategoryEdit extends Component
{
    public int $categoryId;
    public string $name = '';
    public string $slug = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:categories,slug',
    ];

    protected $messages = [
        'name.required' => 'El nombre de la categoría es obligatorio.',
        'slug.required' => 'El slug es obligatorio.',
        'slug.unique' => 'Este slug ya está registrado.',
    ];

    public function mount(GetCategoryUseCase $getUseCase)
    {
        $category = $getUseCase->execute($this->categoryId);

        $this->name = $category->name;
        $this->slug = $category->slug;

        $this->rules['slug'] = 'required|string|max:255|unique:categories,slug,' . $category->id;
    }

    public function save(UpdateCategoryUseCase $updateUseCase)
    {
        $this->validate();

        $dto = new UpdateCategoryDTO(
            name: $this->name,
            slug: $this->slug,
        );

        $updateUseCase->execute($this->categoryId, $dto);

        return redirect()->route('ca.categories.show', $this->categoryId)
            ->with('success', 'Categoría actualizada exitosamente.');
    }

    public function render()
    {
        return view('livewire.category.category-edit')->layout('layouts.app');
    }
}
