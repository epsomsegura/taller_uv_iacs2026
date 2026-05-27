<?php

namespace App\Src\Category\Application\UseCases;

use App\Src\Category\Domain\Contracts\CategoryRepositoryInterface;
use App\Src\Category\Domain\Entities\CategoryEntity;

class GetCategoryUseCase
{
    public function __construct(
        private readonly CategoryRepositoryInterface $repository
    ) {}

    public function execute(int $id): CategoryEntity
    {
        return $this->repository->findById($id);
    }
}
