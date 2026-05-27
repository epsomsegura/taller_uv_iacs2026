@extends('layouts.app')

@section('title', 'Categorías (Clean Architecture)')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Categorías</h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('ca.categories.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nueva Categoría
            </a>
        </div>
    </div>

    <livewire:category.category-index />
</div>
@endsection
