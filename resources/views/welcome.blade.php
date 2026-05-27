@extends('layouts.app')

@section('title', 'Bienvenido')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <h1 class="display-4 fw-bold mb-3">Bienvenido a la Gestión de Productos</h1>
                        <p class="lead text-muted">
                            Sistema integral para administrar proveedores, categorías y productos con una interfaz simple y
                            moderna
                        </p>
                    </div>

                    <!-- MVC Section -->
                    <div class="row mt-4">
                        <div class="col-12 mb-4">
                            <h6 class="fw-bold mb-3">Arquitectura MVC Tradicional</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <div class="card-body text-center p-4">
                                            <i class="bi bi-building" style="font-size: 2rem; color: #0d6efd;"></i>
                                            <h6 class="card-title fw-bold mt-2">Proveedores</h6>
                                            <a href="{{ route('providers.index') }}" class="btn btn-primary btn-sm mt-3">
                                                Acceder
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <div class="card-body text-center p-4">
                                            <i class="bi bi-tags" style="font-size: 2rem; color: #198754;"></i>
                                            <h6 class="card-title fw-bold mt-2">Categorías</h6>
                                            <a href="{{ route('categories.index') }}" class="btn btn-success btn-sm mt-3">
                                                Acceder
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <div class="card-body text-center p-4">
                                            <i class="bi bi-box" style="font-size: 2rem; color: #0dcaf0;"></i>
                                            <h6 class="card-title fw-bold mt-2">Productos</h6>
                                            <a href="{{ route('products.index') }}" class="btn btn-info btn-sm mt-3">
                                                Acceder
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Clean Architecture Section -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h6 class="fw-bold mb-3">Arquitectura Limpia (Clean Architecture + Livewire 3)</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <div class="card-body text-center p-4">
                                            <i class="bi bi-building" style="font-size: 2rem; color: #ffc107;"></i>
                                            <h6 class="card-title fw-bold mt-2">Proveedores</h6>
                                            <a href="{{ route('ca.providers.index') }}" class="btn btn-warning btn-sm mt-3">
                                                Acceder
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <div class="card-body text-center p-4">
                                            <i class="bi bi-tags" style="font-size: 2rem; color: #ffc107;"></i>
                                            <h6 class="card-title fw-bold mt-2">Categorías</h6>
                                            <a href="{{ route('ca.categories.index') }}" class="btn btn-warning btn-sm mt-3">
                                                Acceder
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm hover-shadow">
                                        <div class="card-body text-center p-4">
                                            <i class="bi bi-box" style="font-size: 2rem; color: #ffc107;"></i>
                                            <h6 class="card-title fw-bold mt-2">Productos</h6>
                                            <a href="{{ route('ca.products.index') }}" class="btn btn-warning btn-sm mt-3">
                                                Acceder
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-shadow:hover {
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
            transition: box-shadow 0.3s ease;
        }

        .border-primary {
            border-top: 3px solid #0d6efd !important;
        }

        .border-success {
            border-top: 3px solid #198754 !important;
        }

        .border-info {
            border-top: 3px solid #0dcaf0 !important;
        }
    </style>
@endsection

@if (Route::has('login'))
    <div class="h-14.5 hidden lg:block"></div>
@endif
</body>

</html>
