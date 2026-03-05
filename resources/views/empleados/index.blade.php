@extends('layouts.app')

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<h1>Lista de Empleados</h1>
<a href="/empleados/create/" class="btn btn-dark my-4">Nuevo Empleado</a>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Telefono</th>
            <th>Departamento</th>
            <th>Cargo</th>
            <th>Salario</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($empleados as $empleado)
        <tr>
            <td>{{$empleado->nombre}} {{$empleado->apellido}}</td>
            <td>{{$empleado->correo}}</td>
            <td>{{$empleado->telefono}}</td>
            <td>{{$empleado->departamento->nombre}}</td>
            <td>{{$empleado->cargo}}</td>
            <td>{{$empleado->salario}}</td>
            <td>
                <a href="/empleados/show/{{$empleado->id}}" class="btn btn-primary">Ver</a>
                <a href="/empleados/edit/{{$empleado->id}}" class="btn btn-warning">Editar</a>
                <form action="/empleados/delete/{{$empleado->id}}" method="POST" style="display:inline-block;">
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