<?php

namespace App\Src\Provider\Application\UseCases;

use App\Src\Provider\Domain\Contracts\ProviderRepositoryInterface;

class DeleteProviderUseCase
{
    public function __construct(
        private readonly ProviderRepositoryInterface $repository
    ) {}

    public function execute(int $id): void
    {
        $this->repository->delete($id);
    }
}
