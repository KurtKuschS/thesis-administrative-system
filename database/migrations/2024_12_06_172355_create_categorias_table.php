<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id(); // Clave primaria
            $table->string('nombre'); // Nombre de la categoría
            $table->text('descripcion')->nullable(); // Descripción opcional
            $table->unsignedBigInteger('parent_id')->nullable(); // ID de la categoría padre
            $table->boolean('status')->default(true); // Estado de la categoría
            $table->string('slug')->unique()->nullable(); // URL amigable
            $table->timestamps(); // created_at y updated_at

            // Clave foránea para la relación con la misma tabla (jerarquía)
            $table->foreign('parent_id')->references('id')->on('categorias')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categorias');
    }
}
