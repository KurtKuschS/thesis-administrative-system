<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('proveedores', function (Blueprint $table) {
            $table->string('rut')->unique()->after('nombre');
            $table->foreignId('marca_id')->nullable()->constrained()->onDelete('set null')->after('direccion');
        });
    }

    public function down()
    {
        Schema::table('proveedores', function (Blueprint $table) {
            $table->dropColumn('rut');
            $table->dropForeign(['marca_id']);
            $table->dropColumn('marca_id');
        });
    }
};
