@extends('layouts.app')

@section('title', 'Productos (Clean Architecture)')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Productos</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('ca.products.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo Producto
            </a>
        </div>
    </div>

    <livewire:product.product-index />
</div>
@endsection
