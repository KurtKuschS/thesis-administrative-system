<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraActividad;

class Producto extends Model
{
    use HasFactory, RegistraActividad;

    protected $fillable = ['nombre', 'precio', 'stock', 'categoria_id', 'marca_id', 'formato'];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class); // Un producto pertenece a una categoría
    }

    public function marca()
    {
        return $this->belongsTo(Marca::class); // Un producto pertenece a una marca
    }
}
