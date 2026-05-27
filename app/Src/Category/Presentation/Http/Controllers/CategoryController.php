<?php

namespace App\Src\Category\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Src\Category\Application\DTOs\CreateCategoryDTO;
use App\Src\Category\Application\DTOs\UpdateCategoryDTO;
use App\Src\Category\Application\UseCases\CreateCategoryUseCase;
use App\Src\Category\Application\UseCases\DeleteCategoryUseCase;
use App\Src\Category\Application\UseCases\GetCategoryUseCase;
use App\Src\Category\Application\UseCases\ListCategoriesUseCase;
use App\Src\Category\Application\UseCases\UpdateCategoryUseCase;
use App\Src\Category\Presentation\Http\FormRequests\StoreCategoryRequest;
use App\Src\Category\Presentation\Http\FormRequests\UpdateCategoryRequest;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private readonly ListCategoriesUseCase $listUseCase,
        private readonly GetCategoryUseCase $getUseCase,
        private readonly CreateCategoryUseCase $createUseCase,
        private readonly UpdateCategoryUseCase $updateUseCase,
        private readonly DeleteCategoryUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        return view('clean-architecture.categories.index');
    }

    public function create(): View
    {
        return view('clean-architecture.categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $dto = CreateCategoryDTO::fromArray($request->validated());
        $this->createUseCase->execute($dto);

        return redirect()->route('ca.categories.index')
            ->with('success', 'Categoría creada exitosamente.');
    }

    public function show(int $ca_category): View
    {
        return view('clean-architecture.categories.show', [
            'category' => $this->getUseCase->execute($ca_category),
        ]);
    }

    public function edit(int $ca_category): View
    {
        return view('clean-architecture.categories.edit', [
            'category' => $this->getUseCase->execute($ca_category),
        ]);
    }

    public function update(UpdateCategoryRequest $request, int $ca_category)
    {
        $dto = UpdateCategoryDTO::fromArray($request->validated());
        $this->updateUseCase->execute($ca_category, $dto);

        return redirect()->route('ca.categories.show', $ca_category)
            ->with('success', 'Categoría actualizada exitosamente.');
    }

    public function destroy(int $ca_category)
    {
        $this->deleteUseCase->execute($ca_category);

        return redirect()->route('ca.categories.index')
            ->with('success', 'Categoría eliminada exitosamente.');
    }
}
