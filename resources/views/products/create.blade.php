@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Nuevo producto</h1>

<form action="{{ route('products.store') }}" method="POST" class="card card-body">
  @csrf

  <div class="mb-3">
    <label class="form-label">Descripción</label>
    <input type="text" name="description" class="form-control" value="{{ old('description') }}" required>
    @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Precio</label>
    <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" required>
    @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Stock</label>
    <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" required>
    @error('stock') <div class="text-danger small">{{ $message }}</div> @enderror
  </div>

  <div class="d-flex gap-2">
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    <button class="btn btn-primary">Guardar</button>
  </div>
</form>
@endsection
