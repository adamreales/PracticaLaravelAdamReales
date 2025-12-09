<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('nombre', 100); // Aqui acabo de crear el campo nombre y los demas campos de la bd
            $table->integer('edad');
            $table->string('telefono', 15);
            $table->string('foto_perfil')->nullable();
            $table->string('email', 150)->unique();
            $table->string('password', 255);


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('usuarios');
    }
};
