@extends('layouts.app')

@section('content')

<h1>Editar Departamento</h1>
<!-- formulario para crear el departamento -->
 <form action="/departamentos/update/{{$departamentos->id}}" method="POST" class="py-5">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $departamentos->nombre }}" required> 
    </div>
    <div class="mb-3">
        <label for="descripcion" class="form-label">Descripción</label>
        <input type="text" class="form-control" id="descripcion" name="descripcion" value="{{ $departamentos->descripcion }}" required> 
    </div>
    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select class="form-select" id="estado" name="estado" required>
            <option value="{{ $departamentos->estado }}" selected>{{ $departamentos->estado }}</option>
            <option value="Activo" {{ $departamentos->estado === 'Activo' ? 'selected' : '' }}>Activo</option>
            <option value="Inactivo" {{ $departamentos->estado === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>
    <button type="submit" class="btn btn-dark">Actualizar</button>
 </form>

@endsection