@extends('layouts.app')

@section('title', 'Producto: ' . $product->name)

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h3 class="mb-0">{{ $product->name }}</h3>
                </div>
                <div class="card-body">
                    <dl class="row">
                        <dt class="col-sm-3">ID:</dt>
                        <dd class="col-sm-9">{{ $product->id }}</dd>

                        <dt class="col-sm-3">Descripción:</dt>
                        <dd class="col-sm-9">{{ $product->description ?? '-' }}</dd>

                        <dt class="col-sm-3">Precio:</dt>
                        <dd class="col-sm-9"><strong>${{ number_format($product->price, 2) }}</strong></dd>

                        <dt class="col-sm-3">Stock:</dt>
                        <dd class="col-sm-9">
                            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $product->stock }} unidades
                            </span>
                        </dd>

                        <dt class="col-sm-3">Proveedor:</dt>
                        <dd class="col-sm-9">
                            <a href="{{ route('providers.show', $product->provider) }}">
                                {{ $product->provider->name }}
                            </a>
                        </dd>

                        <dt class="col-sm-3">Categorías:</dt>
                        <dd class="col-sm-9">
                            @if ($product->categories->count() > 0)
                                @foreach ($product->categories as $category)
                                    <a href="{{ route('categories.show', $category) }}" class="badge bg-success">
                                        {{ $category->name }}
                                    </a>
                                @endforeach
                            @else
                                <span class="text-muted">Sin categorías</span>
                            @endif
                        </dd>

                        <dt class="col-sm-3">Creado:</dt>
                        <dd class="col-sm-9">{{ $product->created_at->format('d/m/Y H:i') }}</dd>
                    </dl>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                            Editar
                        </a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('¿Estás seguro?')">
                                Eliminar
                            </button>
                        </form>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">
                            Volver
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información relacionada -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Información del Proveedor</h5>
                </div>
                <div class="card-body">
                    <p><strong>{{ $product->provider->name }}</strong></p>
                    @if ($product->provider->email)
                        <p><small class="text-muted">{{ $product->provider->email }}</small></p>
                    @endif
                    @if ($product->provider->phone)
                        <p><small class="text-muted">{{ $product->provider->phone }}</small></p>
                    @endif
                    <a href="{{ route('providers.show', $product->provider) }}" class="btn btn-sm btn-outline-primary">
                        Ver Proveedor
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
