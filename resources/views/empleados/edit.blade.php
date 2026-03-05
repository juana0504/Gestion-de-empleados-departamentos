@extends('layouts.app')

@section('content')

<h1>Editar Empleado</h1>
<form action="/empleados/update/{{$empleados->id}}" method="POST" class="py-5">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" value="{{$empleados->nombre}}" required>
    </div>
    <div class="mb-3">
        <label for="apellido" class="form-label">Apellido</label>
        <input type="text" class="form-control" id="apellido" name="apellido" value="{{$empleados->apellido}}" required>
    </div>
    <div class="mb-3">
        <label for="correo" class="form-label">Correo</label>
        <input type="text" class="form-control" id="correo" name="correo" value="{{$empleados->correo}}" required>
    </div>
    <div class="mb-3">
        <label for="telefono" class="form-label">Telefono</label>
        <input type="text" class="form-control" id="telefono" name="telefono" value="{{$empleados->telefono}}" required>
    </div>
    <div class="mb-3">
        <label for="cargo" class="form-label">Cargo</label>
        <select class="form-select" id="cargo" name="cargo" required>
            <option value="{{$empleados->cargo}}">Seleccione un cargo</option>
            <option value="Gerente_General" {{ $empleados->cargo === 'Gerente_General' ? 'selected' : '' }}>Gerente General</option>
            <option value="Jefe_de_Recursos_Humanos" {{ $empleados->cargo === 'Jefe_de_Recursos_Humanos' ? 'selected' : '' }}>Jefe de Recursos Humanos</option>
            <option value="Desarrollador_de_Software" {{ $empleados->cargo === 'Desarrollador_de_Software' ? 'selected' : '' }}>Desarrollador de Software</option>
            <option value="Contador" {{ $empleados->cargo === 'Contador' ? 'selected' : '' }}>Contador</option>
            <option value="Analista_de_Marketing" {{ $empleados->cargo === 'Analista_de_Marketing' ? 'selected' : '' }}>Analista de Marketing</option>
            <option value="Asistente_Administrativo" {{ $empleados->cargo === 'Asistente_Administrativo' ? 'selected' : '' }}>Asistente Administrativo</option>
            <option value="Soporte_Técnico" {{ $empleados->cargo === 'Soporte_Técnico' ? 'selected' : '' }}>Soporte Técnico</option>
            <option value="Coordinador_de_Operaciones" {{ $empleados->cargo === 'Coordinador_de_Operaciones' ? 'selected' : '' }}>Coordinador de Operaciones</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="salario" class="form-label">Salario</label>
        <input type="number" class="form-control" id="salario" name="salario" value="{{$empleados->salario}}" required>
    </div>
    <div class="mb-3">
    <label for="departamento" class="form-label">Departamento</label>
    <select class="form-select" id="departamento_id" name="departamento_id" required>

        @foreach($departamentos as $departamento)
        <option value="{{ $departamento->id }}"
            {{ $empleados->departamento_id == $departamento->id ? 'selected' : '' }}>
            {{ $departamento->nombre }}
        </option>
        @endforeach

    </select>
</div>
    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select class="form-select" id="estado" name="estado" required>
            <option value="">Seleccione un estado</option>
            <option value="Activo" {{ $empleados->estado === 'Activo' ? 'selected' : '' }}>Activo</option>
            <option value="Inactivo" {{ $empleados->estado === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>
    </div>
    <button type="submit" class="btn btn-dark">Actualizar Empleado</button>
</form>


@endsection