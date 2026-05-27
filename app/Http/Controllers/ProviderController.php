<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProviderRequest;
use App\Http\Requests\UpdateProviderRequest;
use App\Models\Provider;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $providers = Provider::with('products')->paginate(10);
        return view('providers.index', ['providers' => $providers]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('providers.create');
        return view('providers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProviderRequest $request): RedirectResponse
    {
        $this->authorize('providers.create');
        Provider::create($request->validated());
        return redirect()->route('providers.index')
            ->with('success', 'Proveedor creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Provider $provider): View
    {
        $provider->load('products');
        return view('providers.show', ['provider' => $provider]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Provider $provider): View
    {
        $this->authorize('providers.update');
        return view('providers.edit', ['provider' => $provider]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProviderRequest $request, Provider $provider): RedirectResponse
    {
        $this->authorize('providers.update');
        $provider->update($request->validated());
        return redirect()->route('providers.show', $provider)
            ->with('success', 'Proveedor actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Provider $provider): RedirectResponse
    {
        $this->authorize('providers.delete');
        $provider->delete();
        return redirect()->route('providers.index')
            ->with('success', 'Proveedor eliminado exitosamente.');
    }
}
