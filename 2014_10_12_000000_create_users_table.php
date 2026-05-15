<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Cambiamos el nombre de la tabla a 'usuarios' para que coincida con tu modelo
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            // Cambiamos 'name' por 'nombre_usuario'
            $table->string('nombre_usuario')->unique(); 
            $table->string('password');
            // Añadimos el campo id_rol que tienes en tu $fillable
            $table->integer('id_rol')->default(1); 
            $table->rememberToken();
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
        // Importante que aquí también diga 'usuarios'
        Schema::dropIfExists('usuarios');
    }
}