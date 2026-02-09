<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraActividad;

class Notificacion extends Model
{
    use HasFactory,RegistraActividad;

    // Nombre de la tabla (opcional si sigue la convención de nombres de Laravel)
    protected $table = 'notificaciones';

    // Campos asignables masivamente (opcional, pero recomendado)
    protected $fillable = [
        'mensaje',
    ];

    // Campos ocultos (opcional)
    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}