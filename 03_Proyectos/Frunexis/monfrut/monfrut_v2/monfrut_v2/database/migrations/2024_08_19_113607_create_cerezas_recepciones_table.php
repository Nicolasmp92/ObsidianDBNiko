<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCerezasRecepcionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cerezas_recepciones', function (Blueprint $table) {
            $table->id();

            $table->string('temporada')->nullable();
            $table->string('codigo')->nullable();
            $table->integer('exportadora_id');
            $table->string('exportadora')->nullable();
            $table->integer('productor_id');
            $table->string('productor')->nullable();
            $table->integer('campo_id');
            $table->string('campo')->nullable();
            $table->string('csg')->nullable();
            $table->integer('especie_id');
            $table->string('especie')->nullable();
            $table->integer('variedad_id');
            $table->string('variedad')->nullable();
            $table->date('fecha_cosecha');
            $table->date('fecha_recepcion');
            $table->date('fecha_inspeccion');
            $table->string('lote')->nullable();
            $table->string('guia')->nullable();
            $table->string('bins')->nullable();
            $table->integer('totes')->nullable();
            $table->string('sdp')->nullable();
            $table->string('planta')->nullable();
            $table->string('cuartel')->nullable();
            $table->string('segregacion')->nullable();
            $table->string('hidrocooler')->nullable();
            $table->string('inspector')->nullable();
            $table->string('estado')->nullable();
            $table->string('estado_email')->nullable();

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
        Schema::dropIfExists('cerezas_recepciones');
    }
}
