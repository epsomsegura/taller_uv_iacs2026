<?php

namespace App\Livewire\Provider;

use App\Src\Provider\Application\DTOs\UpdateProviderDTO;
use App\Src\Provider\Application\UseCases\GetProviderUseCase;
use App\Src\Provider\Application\UseCases\UpdateProviderUseCase;
use Livewire\Component;

class ProviderEdit extends Component
{
    public int $providerId;
    public string $name = '';
    public string $email = '';
    public string $phone = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|unique:providers,email',
        'phone' => 'nullable|string|max:20',
    ];

    protected $messages = [
        'name.required' => 'El nombre del proveedor es obligatorio.',
        'email.email' => 'El correo debe ser un email válido.',
        'email.unique' => 'Este correo ya está registrado.',
    ];

    public function mount(GetProviderUseCase $getUseCase)
    {
        $provider = $getUseCase->execute($this->providerId);

        $this->name = $provider->name;
        $this->email = $provider->email ?? '';
        $this->phone = $provider->phone ?? '';

        $this->rules['email'] = 'nullable|email|unique:providers,email,' . $provider->id;
    }

    public function save(UpdateProviderUseCase $updateUseCase)
    {
        $this->validate();

        $dto = new UpdateProviderDTO(
            name: $this->name,
            email: $this->email ?: null,
            phone: $this->phone ?: null,
        );

        $updateUseCase->execute($this->providerId, $dto);

        return redirect()->route('ca.providers.show', $this->providerId)
            ->with('success', 'Proveedor actualizado exitosamente.');
    }

    public function render()
    {
        return view('livewire.provider.provider-edit')->layout('layouts.app');
    }
}
