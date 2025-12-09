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
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->string('email');
            $table->unsignedBigInteger('id_ruta');
            $table->integer('asientos_reservados');
            $table->boolean('estatus')->default(false);
     
            $table->foreign('email')->references('email')->on('usuarios')->onDelete('cascade');
            $table->foreign('id_ruta')->references('id')->on("rutas")->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reservas');
    }
};
