<?php

namespace App\Src\Category\Application\UseCases;

use App\Src\Category\Domain\Contracts\CategoryRepositoryInterface;

class DeleteCategoryUseCase
{
    public function __construct(
        private readonly CategoryRepositoryInterface $repository
    ) {}

    public function execute(int $id): void
    {
        $this->repository->delete($id);
    }
}
