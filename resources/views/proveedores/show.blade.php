@extends('layouts.app')

@section('title', 'Detalle del Proveedor')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3><i class="bi bi-eye"></i> Detalle del Proveedor</h3>
                <div>
                    <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <form action="{{ route('proveedores.destroy', $proveedor->id) }}" 
                          method="POST" 
                          class="d-inline"
                          onsubmit="return confirm('¿Está seguro de eliminar este proveedor? Se eliminarán también sus muebles.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h4>Información del Proveedor</h4>
                        <table class="table">
                            <tr>
                                <th width="40%">ID:</th>
                                <td>{{ $proveedor->id }}</td>
                            </tr>
                            <tr>
                                <th>Nombre:</th>
                                <td>{{ $proveedor->nombre }}</td>
                            </tr>
                            <tr>
                                <th>Ciudad:</th>
                                <td>{{ $proveedor->ciudad }}</td>
                            </tr>
                            <tr>
                                <th>Total Muebles:</th>
                                <td>
                                    <span class="badge bg-info">
                                        {{ $proveedor->muebles->count() }} muebles
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Creado:</th>
                                <td>{{ $proveedor->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Actualizado:</th>
                                <td>{{ $proveedor->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4>Estadísticas</h4>
                        <div class="card bg-light">
                            <div class="card-body">
                                <p><strong>Stock Total:</strong> {{ $proveedor->muebles->sum('stock') }} unidades</p>
                                <p><strong>Valor Inventario:</strong> ${{ number_format($proveedor->muebles->sum(function($mueble) { return $mueble->precio * $mueble->stock; }), 2) }}</p>
                                <p><strong>Precio Promedio:</strong> ${{ $proveedor->muebles->count() > 0 ? number_format($proveedor->muebles->avg('precio'), 2) : '0.00' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <h4>Muebles de este Proveedor</h4>
                @if($proveedor->muebles->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Imagen</th>
                                    <th>Nombre</th>
                                    <th>Material</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($proveedor->muebles as $mueble)
                                    <tr>
                                        <td>
                                            @if($mueble->imagen)
                                                <img src="{{ asset('storage/' . $mueble->imagen) }}" 
                                                     alt="{{ $mueble->nombre }}" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <span class="text-muted">Sin imagen</span>
                                            @endif
                                        </td>
                                        <td>{{ $mueble->nombre }}</td>
                                        <td>{{ $mueble->material }}</td>
                                        <td>${{ number_format($mueble->precio, 2) }}</td>
                                        <td>
                                            <span class="badge {{ $mueble->stock > 10 ? 'bg-success' : ($mueble->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                                                {{ $mueble->stock }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('muebles.show', $mueble) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('muebles.edit', $mueble) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Este proveedor no tiene muebles registrados aún.
                    </div>
                @endif

                <div class="mt-4">
                    <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al listado
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection