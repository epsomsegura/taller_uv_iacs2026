@extends('layouts.app')

@section('title', 'Editar Producto')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Editar Producto</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('ca.products.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <livewire:product.product-edit :productId="$product->id" />
</div>
@endsection
