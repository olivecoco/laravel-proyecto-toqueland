<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRegistroJardinTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('registro_jardin', function (Blueprint $table) {
            $table->id();
            // AGREGAMOS LAS COLUMNAS QUE FALTAN:
            $table->string('jardin');    // Para la Zona
            $table->string('ubicacion'); // Para el Incidente
            $table->string('dui');       // Para el Responsable
            $table->string('estado');    // Para el Estado
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('registro_jardin');
    }
}