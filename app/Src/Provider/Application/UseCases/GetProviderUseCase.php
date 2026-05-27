<?php

namespace App\Src\Provider\Application\UseCases;

use App\Src\Provider\Domain\Contracts\ProviderRepositoryInterface;
use App\Src\Provider\Domain\Entities\ProviderEntity;

class GetProviderUseCase
{
    public function __construct(
        private readonly ProviderRepositoryInterface $repository
    ) {}

    public function execute(int $id): ProviderEntity
    {
        return $this->repository->findById($id);
    }
}
