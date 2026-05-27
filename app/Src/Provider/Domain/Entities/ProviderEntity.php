<?php

namespace App\Src\Provider\Domain\Entities;

use App\Models\Provider;

class ProviderEntity
{
    public function __construct(
        public readonly int     $id,
        public readonly string  $name,
        public readonly ?string $email,
        public readonly ?string $phone,
    ) {}

    public static function fromModel(Provider $model): self
    {
        return new self(
            id:    $model->id,
            name:  $model->name,
            email: $model->email,
            phone: $model->phone,
        );
    }

    public function toArray(): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}
