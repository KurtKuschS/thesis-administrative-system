<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraActividad;

class Pedido extends Model
{
    use HasFactory,RegistraActividad;

    protected $fillable = ['cliente_id', 'total_neto', 'total_bruto', 'created_at'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function productos()
    {
        return $this->belongsToMany(\App\Models\Producto::class, 'pedido_producto') // Nombre de la tabla pivote
            ->withPivot('cantidad', 'regalo') // Campos adicionales de la tabla pivote
            ->withTimestamps();
    }
}
