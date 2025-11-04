@extends('layouts.app')

@section('title', 'Lista de Muebles')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="bi bi-box-seam"></i> Muebles</h1>
    <a href="{{ route('muebles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Mueble
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Material</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Proveedor</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($muebles as $mueble)
                        <tr>
                            <td>{{ $mueble->id }}</td>
                            <td>
                                @if($mueble->imagen)
                                    <img src="{{ asset('storage/' . $mueble->imagen) }}" 
                                        alt="{{ $mueble->nombre }}" 
                                        class="img-thumbnail"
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
                            <td>{{ $mueble->proveedor->nombre }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('muebles.show', $mueble) }}" 
                                       class="btn btn-sm btn-info" title="Ver">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('muebles.edit', $mueble) }}" 
                                       class="btn btn-sm btn-warning" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('muebles.destroy', $mueble) }}" 
                                          method="POST" 
                                          class="d-inline"
                                          onsubmit="return confirm('¿Está seguro de eliminar este mueble?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No hay muebles registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $muebles->links() }}
        </div>
    </div>
</div>
@endsection