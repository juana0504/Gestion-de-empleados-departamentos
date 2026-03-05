@extends('layouts.app')

@section('content')

<h1>Bienvenido al sistema de gestión de empleados y departamentos</h1>
<p>Utiliza el menú de navegación para acceder a las secciones de departamentos y empleados.</p>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Departamento</th>
            <th>Empleado</th>
        </tr>
    </thead>
    <tbody>
       
        <tr>
            @foreach($departamentos as $departamento)
            <td>{{ $departamento->nombre }}</td>
            @endforeach
            @foreach($empleados as $empleado)
            <td>{{ $empleado->nombre }} {{ $empleado->apellido }}</td>
            <td>{{ $empleado->correo}}</td>
            <td>{{ $empleado->cargo}}</td>
            @endforeach
        </tr>
    </tbody>
</table>

@endsection