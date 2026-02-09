<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductosTable extends Migration
{
    public function up()
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id(); // ID del producto
            $table->string('nombre'); // Nombre del producto
            $table->decimal('precio', 8, 2); // Precio
            $table->integer('stock'); // Stock
            $table->unsignedBigInteger('categoria_id'); // Relación con categorías
            $table->unsignedBigInteger('marca_id'); // Relación con marcas
            $table->string('formato'); // Formato (ejemplo: 1kg, 500ml)
            $table->timestamps(); // created_at y updated_at

            // Relaciones
            $table->foreign('categoria_id')->references('id')->on('categorias')->onDelete('cascade');
            $table->foreign('marca_id')->references('id')->on('marcas')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('productos');
    }
}
