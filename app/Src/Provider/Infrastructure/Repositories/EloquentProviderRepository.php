<?php

namespace App\Src\Provider\Infrastructure\Repositories;

use App\Models\Provider;
use App\Src\Provider\Application\DTOs\CreateProviderDTO;
use App\Src\Provider\Application\DTOs\UpdateProviderDTO;
use App\Src\Provider\Domain\Contracts\ProviderRepositoryInterface;
use App\Src\Provider\Domain\Entities\ProviderEntity;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentProviderRepository implements ProviderRepositoryInterface
{
    public function __construct(
        private readonly Provider $model
    ) {}

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->with('products')->paginate($perPage);
    }

    public function findById(int $id): ProviderEntity
    {
        $model = $this->model->with('products')->findOrFail($id);

        return ProviderEntity::fromModel($model);
    }

    public function create(CreateProviderDTO $dto): ProviderEntity
    {
        $model = $this->model->create($dto->toArray());

        return ProviderEntity::fromModel($model);
    }

    public function update(int $id, UpdateProviderDTO $dto): ProviderEntity
    {
        $model = $this->model->findOrFail($id);
        $model->update($dto->toArray());
        $model->refresh();

        return ProviderEntity::fromModel($model);
    }

    public function delete(int $id): void
    {
        $this->model->findOrFail($id)->delete();
    }
}
