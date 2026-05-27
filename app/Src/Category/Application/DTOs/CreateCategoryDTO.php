<?php

namespace App\Src\Category\Application\DTOs;

class CreateCategoryDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            slug: $data['slug'],
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
        ];
    }
}
