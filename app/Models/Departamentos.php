<?php

namespace App\Models;

use App\Http\Controllers\EmpleadosController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departamentos extends Model
{
    use HasFactory;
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
