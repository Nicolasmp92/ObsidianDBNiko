<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCerezasProcesosEmbalajesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cerezas_procesos_embalajes', function (Blueprint $table) {
            $table->id();

             //INFO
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
             $table->string('turno')->nullable();
             $table->string('planta')->nullable();


            //DATOS
            $table->integer('embalaje_id');
            $table->string('embalaje')->nullable();
            $table->string('envase')->nullable();
            $table->string('categoria')->nullable();
            $table->string('etiqueta')->nullable();
            $table->integer('numero');
            $table->string('posee_plu')->nullable();
            $table->string('numero_plu')->nullable();
            $table->string('upc')->nullable();
            $table->string('nota_calidad')->nullable();
            $table->string('nota_condicion')->nullable();
            $table->longText('observaciones')->nullable();


            $table->unsignedBigInteger('proceso_id');
            $table->foreign('proceso_id')
                  ->references('id')
                  ->on('cerezas_procesos')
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
        Schema::dropIfExists('cerezas_procesos_embalajes');
    }
}
