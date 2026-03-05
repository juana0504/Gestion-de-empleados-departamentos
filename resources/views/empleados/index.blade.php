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
                <a href="#" class="btn btn-primary">Ver</a>
                <a href="#" class="btn btn-warning">Editar</a>
                <a href="#" class="btn btn-danger">Eliminar</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>


@endsection