<?php

namespace App\Http\Controllers;

use App\Models\Empleados;
use App\Models\Departamentos;
use Illuminate\Http\Request;

class EmpleadosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $empleados = Empleados::all();
        return view('empleados.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departamentos = Departamentos::all();
        return view('empleados.create', compact('departamentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required',
            'apellido'     => 'required',
            'correo'       => 'required|email',
            'telefono'     => 'required',
            'departamento_id' => 'required|exists:departamentos,id',
            'cargo'        => 'required',
            'salario'      => 'required|numeric',
        ]);

        Empleados::create($request->all());
        
        return redirect('/empleados')
            ->with('success', 'Empleado creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Empleados $empleados)
    {
        return view('empleados.show', compact('empleados'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleados $empleados)
    {
        $departamentos = Departamentos::all();
        return view('empleados.edit', compact('departamentos', 'empleados'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Empleados $empleados)
    {
        $request->validate([
            'nombre'       => 'required',
            'apellido'     => 'required',
            'correo'       => 'required|email',
            'telefono'     => 'required',
            'departamento_id' => 'required|exists:departamentos,id',
            'cargo'        => 'required',
            'salario'      => 'required|numeric',
        ]);

        $empleados->update($request->all());
        
        return redirect('/empleados')
            ->with('success', 'Empleado actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Empleados $empleados)
    {
        $empleados->delete();

        return redirect('/empleados')
            ->with('success', 'Empleado eliminado correctamente');
    }
}
