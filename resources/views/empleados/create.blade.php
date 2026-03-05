@extends('layouts.app')

@section('content')

<form action="/empleados" method="POST" class="py-5">
    @csrf
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>
    <div class="mb-3">
        <label for="apellido" class="form-label">Apellido</label>
        <input type="text" class="form-control" id="apellido" name="apellido" required>
    </div>
    <div class="mb-3">
        <label for="correo" class="form-label">Correo</label>
        <input type="text" class="form-control" id="correo" name="correo" required>
    </div>
    <div class="mb-3">
        <label for="telefono" class="form-label">Telefono</label>
        <input type="text" class="form-control" id="telefono" name="telefono" required>
    </div>
    <div class="mb-3">
        <label for="cargo" class="form-label">Cargo</label>
        <select class="form-select" id="cargo" name="cargo" required>
            <option value="">Seleccione un cargo</option>
            <option value="Gerente_General">Gerente General</option>
            <option value="Jefe_de_Recursos_Humanos">Jefe de Recursos Humanos</option>
            <option value="Desarrollador_de_Software">Desarrollador de Software</option>
            <option value="Contador">Contador</option>
            <option value="Analista_de_Marketing">Analista de Marketing</option>
            <option value="Asistente_Administrativo">Asistente Administrativo</option>
            <option value="Soporte_Técnico">Soporte Técnico</option>
            <option value="Coordinador_de_Operaciones">Coordinador de Operaciones</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="salario" class="form-label">Salario</label>
        <input type="number" class="form-control" id="salario" name="salario" required>
    </div>
    <div class="mb-3">
        <label for="departamento" class="form-label">Departamento</label>
        <select class="form-select" id="departamento_id" name="departamento_id" required>
            <option value="">Seleccione un departamento</option>
            @foreach($departamentos as $departamento)
            <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select class="form-select" id="estado" name="estado" required>
            <option value="">Seleccione un estado</option>
            <option value="Activo">Activo</option>
            <option value="Inactivo">Inactivo</option>
        </select>
    </div>
    <button type="submit" class="btn btn-dark">Crear Empleado</button>
</form>

@endsection