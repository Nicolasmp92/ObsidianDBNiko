<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarozosProcesosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carozos_procesos', function (Blueprint $table) {
            $table->id();

            $table->string('temporada');
            $table->string('proceso')->nullable();
            $table->string('codigo')->nullable();
            $table->string('exportadora')->nullable();
            $table->integer('exportadora_id');
            $table->string('productor')->nullable();
            $table->integer('productor_id');
            $table->integer('campo_id');
            $table->string('campo')->nullable();
            $table->string('csg')->nullable();
            $table->string('especie')->nullable();
            $table->integer('especie_id');
            $table->string('variedad')->nullable();
            $table->integer('variedad_id');
            $table->date('fecha_proceso');
            $table->string('inspector')->nullable();
            $table->string('turno')->nullable();
            $table->string('planta')->nullable();
            $table->string('estado')->nullable();
            $table->string('estado_email')->nullable();
            $table->longText('observaciones')->nullable();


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
        Schema::dropIfExists('carozos_procesos');
    }
}
