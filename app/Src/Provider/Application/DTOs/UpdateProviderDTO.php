<?php

namespace App\Src\Provider\Application\DTOs;

class UpdateProviderDTO
{
    public function __construct(
        public readonly string  $name,
        public readonly ?string $email = null,
        public readonly ?string $phone = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name:  $data['name'],
            email: $data['email'] ?? null,
            phone: $data['phone'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name'  => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}
