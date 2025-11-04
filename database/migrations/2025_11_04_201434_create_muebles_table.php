<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('muebles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nombre');
            $table->string('material');
            $table->decimal('precio', 8, 2);
            $table->integer('stock');
            $table->unsignedBigInteger('proveedor_id'); // 👈 compatible con bigIncrements
            $table->string('imagen')->nullable();
            $table->timestamps();
        });

        // Agrega la FK después de que AMBAS tablas existan
        Schema::table('muebles', function (Blueprint $table) {
            $table->foreign('proveedor_id')
                  ->references('id')
                  ->on('proveedores')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('muebles', function (Blueprint $table) {
            $table->dropForeign(['proveedor_id']);
        });
        Schema::dropIfExists('muebles');
    }
};