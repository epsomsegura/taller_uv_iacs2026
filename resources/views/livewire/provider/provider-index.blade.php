<div class="card">
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-4">
                <input type="text" class="form-control" placeholder="Buscar por nombre...">
            </div>
        </div>

        @forelse($providers as $provider)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="card-title">{{ $provider->name }}</h5>
                            @if($provider->email)
                                <p class="card-text text-muted">{{ $provider->email }}</p>
                            @endif
                            @if($provider->phone)
                                <p class="card-text text-muted">{{ $provider->phone }}</p>
                            @endif
                        </div>
                        <div class="col-md-4 text-end">
                            <a href="{{ route('ca.providers.show', $provider->id) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('ca.providers.edit', $provider->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('ca.providers.destroy', $provider->id) }}" method="POST" class="d-inline">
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
                No hay proveedores registrados.
            </div>
        @endforelse

        @if($providers->hasPages())
            <nav aria-label="Page navigation">
                {{ $providers->links() }}
            </nav>
        @endif
    </div>
</div>
