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
        Schema::create('vehiculos', function (Blueprint $table) {
       
            $table->timestamps();

            $table->string('marca');
            $table->string('modelo');
            $table->string('matricula')->primary();
            $table->integer('any');
            $table->string('foto')->nullable();
            $table->string('propietario')->nullable();
            
            $table->foreign('propietario')
            ->references('email')
            ->on('usuarios')
            ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vehiculos');
    }
};
