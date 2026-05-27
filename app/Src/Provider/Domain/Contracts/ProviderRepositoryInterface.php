<?php

namespace App\Src\Provider\Domain\Contracts;

use App\Src\Provider\Application\DTOs\CreateProviderDTO;
use App\Src\Provider\Application\DTOs\UpdateProviderDTO;
use App\Src\Provider\Domain\Entities\ProviderEntity;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProviderRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    public function findById(int $id): ProviderEntity;

    public function create(CreateProviderDTO $dto): ProviderEntity;

    public function update(int $id, UpdateProviderDTO $dto): ProviderEntity;

    public function delete(int $id): void;
}
