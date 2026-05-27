@extends('layouts.app')

@section('title', 'Proveedores (Clean Architecture)')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Proveedores</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('ca.providers.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Proveedor
            </a>
        </div>
    </div>

    <livewire:provider.provider-index />
</div>
@endsection
