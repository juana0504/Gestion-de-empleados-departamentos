<?php

namespace App\Http\Controllers;

use App\Models\Departamentos;
use Illuminate\Http\Request;

class DepartamentosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departamentos = Departamentos::all();
        return view('departamentos.index', compact('departamentos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departamentos = Departamentos::all();
        return view('departamentos.create', compact('departamentos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required',
            'descripcion' => 'required',
            'estado'      => 'required|in:Activo,Inactivo',
        ]);

        Departamentos::create($request->all());
        
        return redirect('/departamentos')
            ->with('success', 'Departamento creado correctamente'); 

    }

    /**
     * Display the specified resource.
     */
    public function show(Departamentos $departamentos)
    {

        return view('departamentos.show', compact('departamentos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Departamentos $departamentos)
    {
        return view('departamentos.edit', compact('departamentos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Departamentos $departamentos)
    {
        $request->validate([
            'nombre'      => 'required',
            'descripcion' => 'required',
            'estado'      => 'required|in:Activo,Inactivo',
        ]);

        $departamentos->update($request->all());
        
        return redirect('/departamentos')
            ->with('success', 'Departamento actualizado correctamente'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Departamentos $departamentos)
    {
        $departamentos->delete();

        return redirect('/departamentos')
            ->with('success', 'Departamento eliminado correctamente');
    }
}
