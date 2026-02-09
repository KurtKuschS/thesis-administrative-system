<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('historial_actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('accion'); // Ejemplo: "Creó un producto", "Modificó un pedido"
            $table->string('modelo')->nullable(); // Tabla o modelo afectado
            $table->unsignedBigInteger('modelo_id')->nullable(); // ID del modelo afectado
            $table->json('datos_anteriores')->nullable(); // Guardar datos antes del cambio
            $table->json('datos_nuevos')->nullable(); // Guardar datos después del cambio
            $table->ipAddress('ip')->nullable(); // IP del usuario
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('historial_actividades');
    }
};
