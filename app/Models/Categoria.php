<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\RegistraActividad;

class Categoria extends Model
{
    use HasFactory, RegistraActividad;

    protected $fillable = ['nombre', 'descripcion', 'parent_id', 'status', 'slug'];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    public function parent()
{
    return $this->belongsTo(Categoria::class, 'parent_id');
}

    public function children()
    {
        return $this->hasMany(Categoria::class, 'parent_id');
    }
}


