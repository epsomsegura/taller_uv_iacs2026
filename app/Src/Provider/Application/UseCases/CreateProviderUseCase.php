<?php

namespace App\Src\Provider\Application\UseCases;

use App\Src\Provider\Application\DTOs\CreateProviderDTO;
use App\Src\Provider\Domain\Contracts\ProviderRepositoryInterface;
use App\Src\Provider\Domain\Entities\ProviderEntity;

class CreateProviderUseCase
{
    public function __construct(
        private readonly ProviderRepositoryInterface $repository
    ) {}

    public function execute(CreateProviderDTO $dto): ProviderEntity
    {
        return $this->repository->create($dto);
    }
}
