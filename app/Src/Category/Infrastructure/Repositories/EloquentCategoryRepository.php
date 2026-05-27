<?php

namespace App\Src\Category\Infrastructure\Repositories;

use App\Models\Category;
use App\Src\Category\Application\DTOs\CreateCategoryDTO;
use App\Src\Category\Application\DTOs\UpdateCategoryDTO;
use App\Src\Category\Domain\Contracts\CategoryRepositoryInterface;
use App\Src\Category\Domain\Entities\CategoryEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentCategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(
        private readonly Category $model
    ) {}

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->with('products')->paginate($perPage);
    }

    public function findById(int $id): CategoryEntity
    {
        $model = $this->model->with('products')->findOrFail($id);

        return CategoryEntity::fromModel($model);
    }

    public function all(): array
    {
        return $this->model->all()->map(fn ($m) => CategoryEntity::fromModel($m))->all();
    }

    public function create(CreateCategoryDTO $dto): CategoryEntity
    {
        $model = $this->model->create($dto->toArray());

        return CategoryEntity::fromModel($model);
    }

    public function update(int $id, UpdateCategoryDTO $dto): CategoryEntity
    {
        $model = $this->model->findOrFail($id);
        $model->update($dto->toArray());
        $model->refresh();

        return CategoryEntity::fromModel($model);
    }

    public function delete(int $id): void
    {
        $this->model->findOrFail($id)->delete();
    }
}
