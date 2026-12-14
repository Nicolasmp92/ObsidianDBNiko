<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarozosRecepcionesCalibresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carozos_recepciones_calibres', function (Blueprint $table) {
            $table->id();

            //INFO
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
            $table->integer('bins')->nullable();
            $table->string('sdp')->nullable();
            $table->string('planta')->nullable();

            //DETALLE
            $table->integer('muestra')->nullable();
            $table->integer('peso_fruto')->nullable();
            $table->string('calibre')->nullable();
            $table->integer('numero_orden')->nullable();

            $table->unsignedBigInteger('recepcion_id');
            $table->foreign('recepcion_id')
                  ->references('id')
                  ->on('carozos_recepciones')
                  ->onDelete('cascade');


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
        Schema::dropIfExists('carozos_recepciones_calibres');
    }
}
