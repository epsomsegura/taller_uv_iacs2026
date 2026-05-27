<?php

namespace App\Src\Category\Application\UseCases;

use App\Src\Category\Application\DTOs\UpdateCategoryDTO;
use App\Src\Category\Domain\Contracts\CategoryRepositoryInterface;
use App\Src\Category\Domain\Entities\CategoryEntity;

class UpdateCategoryUseCase
{
    public function __construct(
        private readonly CategoryRepositoryInterface $repository
    ) {}

    public function execute(int $id, UpdateCategoryDTO $dto): CategoryEntity
    {
        return $this->repository->update($id, $dto);
    }
}
