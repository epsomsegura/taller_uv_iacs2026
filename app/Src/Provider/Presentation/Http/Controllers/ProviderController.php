<?php

namespace App\Src\Provider\Presentation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Src\Provider\Application\DTOs\CreateProviderDTO;
use App\Src\Provider\Application\DTOs\UpdateProviderDTO;
use App\Src\Provider\Application\UseCases\CreateProviderUseCase;
use App\Src\Provider\Application\UseCases\DeleteProviderUseCase;
use App\Src\Provider\Application\UseCases\GetProviderUseCase;
use App\Src\Provider\Application\UseCases\ListProvidersUseCase;
use App\Src\Provider\Application\UseCases\UpdateProviderUseCase;
use App\Src\Provider\Presentation\Http\FormRequests\StoreProviderRequest;
use App\Src\Provider\Presentation\Http\FormRequests\UpdateProviderRequest;
use Illuminate\View\View;

class ProviderController extends Controller
{
    public function __construct(
        private readonly ListProvidersUseCase $listUseCase,
        private readonly GetProviderUseCase $getUseCase,
        private readonly CreateProviderUseCase $createUseCase,
        private readonly UpdateProviderUseCase $updateUseCase,
        private readonly DeleteProviderUseCase $deleteUseCase,
    ) {}

    public function index(): View
    {
        return view('clean-architecture.providers.index');
    }

    public function create(): View
    {
        return view('clean-architecture.providers.create');
    }

    public function store(StoreProviderRequest $request)
    {
        $dto = CreateProviderDTO::fromArray($request->validated());
        $this->createUseCase->execute($dto);

        return redirect()->route('ca.providers.index')
            ->with('success', 'Proveedor creado exitosamente.');
    }

    public function show(int $ca_provider): View
    {
        return view('clean-architecture.providers.show', [
            'provider' => $this->getUseCase->execute($ca_provider),
        ]);
    }

    public function edit(int $ca_provider): View
    {
        return view('clean-architecture.providers.edit', [
            'provider' => $this->getUseCase->execute($ca_provider),
        ]);
    }

    public function update(UpdateProviderRequest $request, int $ca_provider)
    {
        $dto = UpdateProviderDTO::fromArray($request->validated());
        $this->updateUseCase->execute($ca_provider, $dto);

        return redirect()->route('ca.providers.show', $ca_provider)
            ->with('success', 'Proveedor actualizado exitosamente.');
    }

    public function destroy(int $ca_provider)
    {
        $this->deleteUseCase->execute($ca_provider);

        return redirect()->route('ca.providers.index')
            ->with('success', 'Proveedor eliminado exitosamente.');
    }
}
