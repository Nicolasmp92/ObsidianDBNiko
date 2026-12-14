<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDagenProcesosPesosEnvasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dagen_procesos_pesos_envases', function (Blueprint $table) {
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
             $table->string('hora')->nullable();
             $table->string('inspector')->nullable();
             $table->integer('embalaje_id');
             $table->string('embalaje')->nullable();
             $table->string('envase')->nullable();
             $table->string('categoria')->nullable();
             $table->string('etiqueta')->nullable();
             $table->string('tipo_envase')->nullable();
             $table->integer('peso_min')->nullable();
             $table->integer('numero')->nullable();

             //PESOS
             $table->integer('peso_1')->nullable();
             $table->integer('peso_2')->nullable();
             $table->integer('peso_3')->nullable();
             $table->integer('peso_4')->nullable();
             $table->integer('peso_5')->nullable();
             $table->integer('peso_6')->nullable();
             $table->integer('peso_7')->nullable();
             $table->integer('peso_8')->nullable();
             $table->integer('peso_9')->nullable();
             $table->integer('peso_10')->nullable();
             $table->decimal('aceptado_porcent', 5,1)->nullable();

             $table->longText('observaciones')->nullable();

             $table->unsignedBigInteger('proceso_id');
             $table->foreign('proceso_id')
                 ->references('id')
                 ->on('dagen_procesos')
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
        Schema::dropIfExists('dagen_procesos_pesos_envases');
    }
}
