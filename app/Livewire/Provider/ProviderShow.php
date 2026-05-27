<?php

namespace App\Livewire\Provider;

use App\Src\Provider\Application\UseCases\GetProviderUseCase;
use Livewire\Component;

class ProviderShow extends Component
{
    public int $providerId;

    public function render(GetProviderUseCase $getUseCase)
    {
        $provider = $getUseCase->execute($this->providerId);

        return view('livewire.provider.provider-show', [
            'provider' => $provider,
        ])->layout('layouts.app');
    }
}
