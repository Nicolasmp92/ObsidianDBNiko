<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateControlesPesosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('controles_pesos', function (Blueprint $table) {
            $table->id();

            $table->date('fecha');
            $table->string('turno')->nullable();
            $table->string('especie')->nullable();
            $table->integer('especie_id');
            $table->string('exportadora')->nullable();
            $table->integer('exportadora_id');
            $table->string('planta')->nullable();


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
        Schema::dropIfExists('controles_pesos');
    }
}
