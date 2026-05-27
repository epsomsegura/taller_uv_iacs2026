<?php

namespace App\Livewire\Provider;

use App\Src\Provider\Application\UseCases\ListProvidersUseCase;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProviderIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    protected $paginationTheme = 'bootstrap';

    public function boot(ListProvidersUseCase $listUseCase): void
    {
        $this->listUseCase = $listUseCase;
    }

    public function render()
    {
        $providers = $this->listUseCase->execute(10);

        return view('livewire.provider.provider-index', [
            'providers' => $providers,
        ])->layout('layouts.app');
    }
}
