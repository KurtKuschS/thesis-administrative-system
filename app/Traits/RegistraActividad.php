<?php

namespace App\Traits;

use App\Models\HistorialActividad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

trait RegistraActividad {
    public static function bootRegistraActividad() {
        static::created(function (Model $model) {
            self::guardarHistorial('creó', $model);
        });

        static::updated(function (Model $model) {
            self::guardarHistorial('modificó', $model);
        });

        static::deleted(function (Model $model) {
            self::guardarHistorial('eliminó', $model);
        });
    }

    protected static function guardarHistorial($accion, Model $model) {
        HistorialActividad::create([
            'user_id' => Auth::id(),
            'accion' => ucfirst($accion),
            'modelo' => class_basename($model),
            'modelo_id' => $model->id,
            'datos_anteriores' => $accion === 'modificó' ? $model->getOriginal() : null,
            'datos_nuevos' => $accion === 'modificó' ? $model->getChanges() : null,
            'ip' => request()->ip(),
        ]);
    }
}
