<?php

namespace App\Src\Product\Application\DTOs;

class CreateProductDTO
{
    public function __construct(
        public readonly string  $name,
        public readonly ?string $description,
        public readonly string  $price,
        public readonly int     $stock,
        public readonly int     $provider_id,
        public readonly array   $categories = [],
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name:        $data['name'],
            description: $data['description'] ?? null,
            price:       $data['price'],
            stock:       $data['stock'],
            provider_id: $data['provider_id'],
            categories:  $data['categories'] ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'name'        => $this->name,
            'description' => $this->description,
            'price'       => $this->price,
            'stock'       => $this->stock,
            'provider_id' => $this->provider_id,
        ];
    }
}
