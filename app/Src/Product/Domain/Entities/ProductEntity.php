<?php

namespace App\Src\Product\Domain\Entities;

use App\Models\Product;
use App\Src\Category\Domain\Entities\CategoryEntity;
use App\Src\Provider\Domain\Entities\ProviderEntity;

class ProductEntity
{
    public function __construct(
        public readonly int             $id,
        public readonly string          $name,
        public readonly ?string         $description,
        public readonly string          $price,
        public readonly int             $stock,
        public readonly int             $provider_id,
        public readonly ?ProviderEntity $provider = null,
        public readonly array           $categories = [],
    ) {}

    public static function fromModel(Product $model): self
    {
        $provider = $model->relationLoaded('provider') && $model->provider
            ? ProviderEntity::fromModel($model->provider)
            : null;

        $categories = $model->relationLoaded('categories')
            ? $model->categories->map(fn ($c) => CategoryEntity::fromModel($c))->all()
            : [];

        return new self(
            id:          $model->id,
            name:        $model->name,
            description: $model->description,
            price:       $model->price,
            stock:       $model->stock,
            provider_id: $model->provider_id,
            provider:    $provider,
            categories:  $categories,
        );
    }

    public function toArray(): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'description' => $this->description,
            'price'       => $this->price,
            'stock'       => $this->stock,
            'provider_id' => $this->provider_id,
            'provider'    => $this->provider?->toArray(),
            'categories'  => array_map(fn ($c) => $c->toArray(), $this->categories),
        ];
    }
}
