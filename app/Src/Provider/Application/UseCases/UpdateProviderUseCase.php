<?php

namespace App\Src\Provider\Application\UseCases;

use App\Src\Provider\Application\DTOs\UpdateProviderDTO;
use App\Src\Provider\Domain\Contracts\ProviderRepositoryInterface;
use App\Src\Provider\Domain\Entities\ProviderEntity;

class UpdateProviderUseCase
{
    public function __construct(
        private readonly ProviderRepositoryInterface $repository
    ) {}

    public function execute(int $id, UpdateProviderDTO $dto): ProviderEntity
    {
        return $this->repository->update($id, $dto);
    }
}
