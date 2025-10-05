@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Detalle del producto #{{ $product->id }}</h1>

<div class="card">
  <div class="card-body">
    <p><strong>Descripción:</strong> {{ $product->description }}</p>
    <p><strong>Precio:</strong> ${{ number_format($product->price,2) }}</p>
    <p><strong>Stock:</strong> {{ $product->stock }}</p>
    <p><strong>Creado:</strong> {{ $product->created_at }}</p>
  </div>
</div>

<div class="mt-3 d-flex gap-2">
  <a class="btn btn-secondary" href="{{ route('products.index') }}">Volver</a>
  <a class="btn btn-warning" href="{{ route('products.edit',$product) }}">Editar</a>
  <form action="{{ route('products.destroy',$product) }}" method="POST" class="d-inline"
        onsubmit="return confirm('¿Eliminar producto?')">
    @csrf @method('DELETE')
    <button class="btn btn-danger">Eliminar</button>
  </form>
</div>
@endsection
