@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 m-0">Productos</h1>
  <a href="{{ route('products.create') }}" class="btn btn-primary">Nuevo</a>
</div>

@if($products->count())
  <div class="table-responsive">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>Descripción</th>
          <th>Precio</th>
          <th>Stock</th>
          <th>Creado</th>
          <th class="text-end">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @foreach($products as $p)
          <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->description }}</td>
            <td>${{ number_format($p->price,2) }}</td>
            <td>{{ $p->stock }}</td>
            <td>{{ $p->created_at->format('Y-m-d') }}</td>
            <td class="text-end">
              <a class="btn btn-sm btn-secondary" href="{{ route('products.show',$p) }}">Ver</a>
              <a class="btn btn-sm btn-warning" href="{{ route('products.edit',$p) }}">Editar</a>
              <form action="{{ route('products.destroy',$p) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('¿Eliminar producto?')">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger">Eliminar</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  {{ $products->links() }}
@else
  <div class="alert alert-info">No hay productos aún.</div>
@endif
@endsection
