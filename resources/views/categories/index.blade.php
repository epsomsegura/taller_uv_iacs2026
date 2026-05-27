@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Categorías</h1>
        @can('categories.create')
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                + Nueva Categoría
            </a>
        @endcan
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Slug</th>
                    <th>Productos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td><span class="badge bg-info">{{ $category->products->count() }}</span></td>
                        <td>
                            @can('categories.find')
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-info">
                                    Ver
                                </a>
                            @endcan
                            @can('categories.update')
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-warning">
                                    Editar
                                </a>
                            @endcan
                            @can('categories.delete')
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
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
                        <td colspan="5" class="text-center text-muted">No hay categorías registradas</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginador -->
    <div class="d-flex justify-content-center mt-4">
        {{ $categories->links() }}
    </div>
@endsection
