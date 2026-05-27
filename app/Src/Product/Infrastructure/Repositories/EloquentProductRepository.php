<?php

namespace App\Src\Product\Infrastructure\Repositories;

use App\Models\Product;
use App\Src\Product\Application\DTOs\CreateProductDTO;
use App\Src\Product\Application\DTOs\UpdateProductDTO;
use App\Src\Product\Domain\Contracts\ProductRepositoryInterface;
use App\Src\Product\Domain\Entities\ProductEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private readonly Product $model
    ) {}

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->with(['provider', 'categories'])->paginate($perPage);
    }

    public function findById(int $id): ProductEntity
    {
        $model = $this->model->with(['provider', 'categories'])->findOrFail($id);

        return ProductEntity::fromModel($model);
    }

    public function create(CreateProductDTO $dto): ProductEntity
    {
        $model = $this->model->create($dto->toArray());

        if (! empty($dto->categories)) {
            $model->categories()->sync($dto->categories);
        }

        $model->load(['provider', 'categories']);

        return ProductEntity::fromModel($model);
    }

    public function update(int $id, UpdateProductDTO $dto): ProductEntity
    {
        $model = $this->model->findOrFail($id);
        $model->update($dto->toArray());

        if (! empty($dto->categories)) {
            $model->categories()->sync($dto->categories);
        } else {
            $model->categories()->detach();
        }

        $model->load(['provider', 'categories']);

        return ProductEntity::fromModel($model);
    }

    public function delete(int $id): void
    {
        $this->model->findOrFail($id)->delete();
    }
}
