@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Crear Producto</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('ca.products.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <livewire:product.product-create />
</div>
@endsection
