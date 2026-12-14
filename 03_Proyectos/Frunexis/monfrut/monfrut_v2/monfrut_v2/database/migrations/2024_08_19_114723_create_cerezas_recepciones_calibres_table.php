<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCerezasRecepcionesCalibresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cerezas_recepciones_calibres', function (Blueprint $table) {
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
             $table->string('bins')->nullable();
             $table->integer('totes')->nullable();
             $table->string('sdp')->nullable();
             $table->string('planta')->nullable();
             $table->string('segregacion')->nullable();

            //DATOS
            $table->integer('numero');
            $table->integer('numero_orden')->nullable();
            $table->string('calibre')->nullable();
            $table->integer('calibre_id');
            $table->string('serie')->nullable();
            $table->string('color')->nullable();
            $table->decimal('rango_min', 10,2)->nullable();
            $table->decimal('rango_max', 10,2)->nullable();
            $table->string('tipo_medicion')->nullable();
            $table->decimal('peso_frutos', 10,2)->nullable();
            $table->decimal('porcentaje', 10,2)->nullable();

            $table->unsignedBigInteger('recepcion_id');
            $table->foreign('recepcion_id')
                  ->references('id')
                  ->on('cerezas_recepciones')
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
        Schema::dropIfExists('cerezas_recepciones_calibres');
    }
}
