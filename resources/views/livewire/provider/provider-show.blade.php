<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <dl class="row">
                    <dt class="col-sm-3">Nombre:</dt>
                    <dd class="col-sm-9">{{ $provider->name }}</dd>

                    @if($provider->email)
                        <dt class="col-sm-3">Email:</dt>
                        <dd class="col-sm-9">{{ $provider->email }}</dd>
                    @endif

                    @if($provider->phone)
                        <dt class="col-sm-3">Teléfono:</dt>
                        <dd class="col-sm-9">{{ $provider->phone }}</dd>
                    @endif
                </dl>
            </div>
            <div class="col-md-4">
                <a href="{{ route('ca.providers.edit', $provider->id) }}" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-pencil"></i> Editar
                </a>
                <form action="{{ route('ca.providers.destroy', $provider->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100" onclick="return confirm('¿Estás seguro?')">
                        <i class="bi bi-trash"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
