@extends('layouts.app')

@section('title', 'Detalle del Mueble')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3><i class="bi bi-eye"></i> Detalle del Mueble</h3>
                <div>
                    <a href="{{ route('muebles.edit', $mueble) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <form action="{{ route('muebles.destroy', $mueble) }}" 
                          method="POST" 
                          class="d-inline"
                          onsubmit="return confirm('¿Está seguro de eliminar este mueble?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        @if($mueble->imagen)
                            <img src="{{ asset('storage/' . $mueble->imagen) }}" 
                                 alt="{{ $mueble->nombre }}" 
                                 class="img-fluid rounded mb-3">
                        @else
                            <div class="text-center p-5 bg-light rounded mb-3">
                                <i class="bi bi-image" style="font-size: 5rem; color: #ccc;"></i>
                                <p class="text-muted">Sin imagen</p>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h4>{{ $mueble->nombre }}</h4>
                        <hr>
                        <table class="table">
                            <tr>
                                <th width="40%">ID:</th>
                                <td>{{ $mueble->id }}</td>
                            </tr>
                            <tr>
                                <th>Material:</th>
                                <td>{{ $mueble->material }}</td>
                            </tr>
                            <tr>
                                <th>Precio:</th>
                                <td class="h5">${{ number_format($mueble->precio, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Stock:</th>
                                <td>
                                    <span class="badge {{ $mueble->stock > 10 ? 'bg-success' : ($mueble->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                                        {{ $mueble->stock }} unidades
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Proveedor:</th>
                                <td>
                                    <a href="{{ route('proveedores.show', $mueble->proveedor) }}">
                                        {{ $mueble->proveedor->nombre }}
                                    </a>
                                    <br>
                                    <small class="text-muted">{{ $mueble->proveedor->ciudad }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Creado:</th>
                                <td>{{ $mueble->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Actualizado:</th>
                                <td>{{ $mueble->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('muebles.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver al listado
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection