@extends('layouts.app')

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


<h1>Lista de Departamentos</h1>
<a href="/departamentos/create/" class="btn btn-dark my-4">Nuevo Departamento</a>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Nombre</th>
            <th>Descripcion</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($departamentos  as $departamento)
        <tr>
            <td>{{ $departamento->nombre }}</td>
            <td>{{ $departamento->descripcion }}</td>
            <td>{{ $departamento->estado }}</td>
            <td>
                <a href="/departamentos/show/{{$departamento->id}}" class="btn btn-primary">Ver</a>
                <a href="/departamentos/edit/{{$departamento->id}}" class="btn btn-warning">Editar</a>
                <form action="/departamentos/delete/{{$departamento->id}}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
                
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection