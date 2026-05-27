@extends('layouts.app')

@section('title', 'Crear Categoría')

@section('content')
<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Crear Categoría</h1>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('ca.categories.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <livewire:category.category-create />
</div>
@endsection
