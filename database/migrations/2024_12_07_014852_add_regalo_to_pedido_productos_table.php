<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRegaloToPedidoProductosTable extends Migration
{
    public function up()
    {
        Schema::table('pedido_productos', function (Blueprint $table) {
            $table->integer('regalo')->default(0)->after('cantidad');
        });
    }

    public function down()
    {
        Schema::table('pedido_productos', function (Blueprint $table) {
            $table->dropColumn('regalo');
        });
    }
}
