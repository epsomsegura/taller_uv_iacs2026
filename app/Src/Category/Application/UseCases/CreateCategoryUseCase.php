<?php

namespace App\Src\Category\Application\UseCases;

use App\Src\Category\Application\DTOs\CreateCategoryDTO;
use App\Src\Category\Domain\Contracts\CategoryRepositoryInterface;
use App\Src\Category\Domain\Entities\CategoryEntity;

class CreateCategoryUseCase
{
    public function __construct(
        private readonly CategoryRepositoryInterface $repository
    ) {}

    public function execute(CreateCategoryDTO $dto): CategoryEntity
    {
        return $this->repository->create($dto);
    }
}
