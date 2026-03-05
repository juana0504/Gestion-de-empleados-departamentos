<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleados extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'telefono',
        'departamento_id',
        'cargo',
        'salario',
        'estado'
    ];

    public function departamento()
    {
        return $this->belongsTo(Departamentos::class);
    }
}
