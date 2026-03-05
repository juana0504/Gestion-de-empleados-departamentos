<?php

namespace App\Models;

use App\Http\Controllers\EmpleadosController;
use Illuminate\Database\Eloquent\Model;

class Departamentos extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'estado'
    ];

    public function empleados()
    {
        return $this->hasMany(Empleados::class);
    }
}
