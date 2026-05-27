<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="Buscar por nombre...">
            </div>
        </div>

        @forelse($categories as $category)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="card-title">{{ $category->name }}</h5>
                            <p class="card-text text-muted"><code>{{ $category->slug }}</code></p>
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('ca.categories.show', $category->id) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('ca.categories.edit', $category->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('ca.categories.destroy', $category->id) }}" method="POST" class="d-inline">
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
                No hay categorías registradas.
            </div>
        @endforelse

        @if($categories->hasPages())
            <nav aria-label="Page navigation">
                {{ $categories->links() }}
            </nav>
        @endif
    </div>
</div>
