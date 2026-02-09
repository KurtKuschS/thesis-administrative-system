<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraActividad;

class Proveedor extends Model
{
    use HasFactory,RegistraActividad;

    protected $table = 'proveedores';

    protected $fillable = ['nombre', 'rut', 'email', 'telefono', 'direccion', 'marca_id'];

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }
}
