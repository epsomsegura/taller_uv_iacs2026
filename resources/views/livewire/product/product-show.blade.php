<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <dl class="row">
                    <dt class="col-sm-3">Nombre:</dt>
                    <dd class="col-sm-9">{{ $product->name }}</dd>

                    @if($product->description)
                        <dt class="col-sm-3">Descripción:</dt>
                        <dd class="col-sm-9">{{ $product->description }}</dd>
                    @endif

                    <dt class="col-sm-3">Precio:</dt>
                    <dd class="col-sm-9">${{ number_format($product->price, 2) }}</dd>

                    <dt class="col-sm-3">Stock:</dt>
                    <dd class="col-sm-9">
                        <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $product->stock }}
                        </span>
                    </dd>

                    <dt class="col-sm-3">Proveedor:</dt>
                    <dd class="col-sm-9">{{ $product->provider->name ?? 'N/A' }}</dd>

                    @if(count($product->categories) > 0)
                        <dt class="col-sm-3">Categorías:</dt>
                        <dd class="col-sm-9">
                            @foreach($product->categories as $category)
                                <span class="badge bg-info">{{ $category->name }}</span>
                            @endforeach
                        </dd>
                    @endif
                </dl>
            </div>
            <div class="col-md-4">
                <a href="{{ route('ca.products.edit', $product->id) }}" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-pencil"></i> Editar
                </a>
                <form action="{{ route('ca.products.destroy', $product->id) }}" method="POST">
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
