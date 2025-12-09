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
        Schema::create('rutas', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            $table->date('dia');
            $table->time('hora');
            $table-> string ('origen');
            $table-> string('desti');
            $table->string('vehiculo');
            $table->integer('places');
            $table->decimal('price',8,2);
            $table->string('descripcion');

            $table->foreign('vehiculo')->references('matricula')->on('vehiculos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rutas');
    }
};
