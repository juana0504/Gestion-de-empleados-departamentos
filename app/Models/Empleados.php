<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Empleados extends Model
{
    use HasFactory;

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
