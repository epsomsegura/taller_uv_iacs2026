<?php

namespace App\Livewire\Provider;

use App\Src\Provider\Application\DTOs\CreateProviderDTO;
use App\Src\Provider\Application\UseCases\CreateProviderUseCase;
use Livewire\Component;

class ProviderCreate extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|unique:providers',
        'phone' => 'nullable|string|max:20',
    ];

    protected $messages = [
        'name.required' => 'El nombre del proveedor es obligatorio.',
        'email.email' => 'El correo debe ser un email válido.',
        'email.unique' => 'Este correo ya está registrado.',
    ];

    public function save(CreateProviderUseCase $createUseCase)
    {
        $this->validate();

        $dto = new CreateProviderDTO(
            name: $this->name,
            email: $this->email ?: null,
            phone: $this->phone ?: null,
        );

        $createUseCase->execute($dto);

        return redirect()->route('ca.providers.index')
            ->with('success', 'Proveedor creado exitosamente.');
    }

    public function render()
    {
        return view('livewire.provider.provider-create')->layout('layouts.app');
    }
}
