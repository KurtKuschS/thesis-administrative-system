<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraActividad;

class PedidoProducto extends Model
{
    use HasFactory,RegistraActividad;

    protected $fillable = ['pedido_id', 'producto_id', 'cantidad'];
}
