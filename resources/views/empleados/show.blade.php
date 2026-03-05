@extends('layouts.app')

@section('content')

<h1>Detalles del Empleado</h1>

<p><strong>Nombre:</strong> {{ $empleados->nombre }} {{ $empleados->apellido }}</p>
<p><strong>Correo:</strong> {{ $empleados->correo }}</p>
<p><strong>Telefono:</strong> {{ $empleados->telefono }}</p>
<p><strong>Departamento:</strong> {{ $empleados->departamento->nombre }}</p>
<p><strong>Cargo:</strong> {{ $empleados->cargo }}</p>
<p><strong>Salario:</strong> {{ $empleados->salario }}</p>

<a href="/empleados" class="btn btn-dark">Volver</a>

@endsection