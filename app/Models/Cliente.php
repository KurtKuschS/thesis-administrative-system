<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraActividad;

class Cliente extends Model
{
    use HasFactory,RegistraActividad;

    protected $fillable = [
        'nombre_cliente',
        'nombre_local',
        'rut',
        'email',
        'telefono',
        'direccion',
        'estado',
    ];
}
