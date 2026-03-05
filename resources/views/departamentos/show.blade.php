@extends('layouts.app')

@section('content')

<h1>Detalles del Departamento</h1>

<p><strong>Nombre:</strong> {{ $departamentos->nombre }}</p>
<p><strong>Descripción:</strong> {{ $departamentos->descripcion }}</p>
<p><strong>Estado:</strong> {{ $departamentos->estado }}</p>

<a href="/departamentos" class="btn btn-secondary">Volver</a>

@endsection