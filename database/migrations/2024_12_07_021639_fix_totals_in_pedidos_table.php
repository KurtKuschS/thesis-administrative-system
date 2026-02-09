<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixTotalsInPedidosTable extends Migration
{
    public function up()
    {
        // Cambiar primero los valores nulos si es necesario
        \DB::table('pedidos')->whereNull('total_neto')->update(['total_neto' => 0]);
        \DB::table('pedidos')->whereNull('total_bruto')->update(['total_bruto' => 0]);

        Schema::table('pedidos', function (Blueprint $table) {
            $table->decimal('total_neto', 10, 2)->default(0)->nullable(false)->change();
            $table->decimal('total_bruto', 10, 2)->default(0)->nullable(false)->change();
        });
    }

    public function down()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->decimal('total_neto', 10, 2)->nullable()->default(null)->change();
            $table->decimal('total_bruto', 10, 2)->nullable()->default(null)->change();
        });
    }
}
