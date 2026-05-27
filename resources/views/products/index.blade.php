@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Productos</h1>
        @can('products.create')
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                + Nuevo Producto
            </a>
        @endcan
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Proveedor</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Categorías</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->provider->name }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            @foreach ($product->categories as $category)
                                <span class="badge bg-success">{{ $category->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            @can('products.find')
                                <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-info">
                                    Ver
                                </a>
                            @endcan
                            @can('products.update')
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">
                                    Editar
                                </a>
                            @endcan
                            @can('products.delete')
                                <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('¿Estás seguro?')">
                                        Eliminar
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No hay productos registrados</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginador -->
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
@endsection
