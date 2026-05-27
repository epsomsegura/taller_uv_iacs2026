<?php

namespace App\Src\Category\Domain\Entities;

use App\Models\Category;

class CategoryEntity
{
    public function __construct(
        public readonly int    $id,
        public readonly string $name,
        public readonly string $slug,
    ) {}

    public static function fromModel(Category $model): self
    {
        return new self(
            id:   $model->id,
            name: $model->name,
            slug: $model->slug,
        );
    }

    public function toArray(): array
    {
        return [
            'id'   => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
        ];
    }
}
