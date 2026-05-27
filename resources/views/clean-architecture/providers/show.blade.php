@extends('layouts.app')

@section('title', 'Ver Proveedor')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>{{ $provider->name }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('ca.providers.index') }}" class="btn btn-secondary">
                <i class="bi bi-list"></i> Volver
            </a>
        </div>
    </div>

    <livewire:provider.provider-show :providerId="$provider->id" />
</div>
@endsection
