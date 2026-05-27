<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="Buscar por nombre...">
            </div>
        </div>

        @forelse($products as $product)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted">
                                <strong>Proveedor:</strong> {{ $product->provider->name ?? 'N/A' }} |
                                <strong>Precio:</strong> ${{ number_format($product->price, 2) }} |
                                <strong>Stock:</strong>
                                <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $product->stock }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('ca.products.show', $product->id) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('ca.products.edit', $product->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('ca.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                No hay productos registrados.
            </div>
        @endforelse

        @if($products->hasPages())
            <nav aria-label="Page navigation">
                {{ $products->links() }}
            </nav>
        @endif
    </div>
</div>
