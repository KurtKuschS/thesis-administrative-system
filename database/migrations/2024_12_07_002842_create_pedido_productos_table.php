<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePedidoProductosTable extends Migration
{
    public function up()
    {
        Schema::create('pedido_productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained()->onDelete('cascade'); // Relación con pedidos
            $table->foreignId('producto_id')->constrained()->onDelete('cascade'); // Relación con productos
            $table->integer('cantidad'); // Cantidad comprada
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pedido_productos');
    }
}
