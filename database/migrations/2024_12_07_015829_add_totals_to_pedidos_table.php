<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalsToPedidosTable extends Migration
{
    public function up()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->decimal('total_neto', 10, 2)->default(0)->after('cliente_id');
            $table->decimal('total_bruto', 10, 2)->default(0)->after('total_neto');
        });
    }

    public function down()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropColumn('total_neto');
            $table->dropColumn('total_bruto');
        });
    }
}
