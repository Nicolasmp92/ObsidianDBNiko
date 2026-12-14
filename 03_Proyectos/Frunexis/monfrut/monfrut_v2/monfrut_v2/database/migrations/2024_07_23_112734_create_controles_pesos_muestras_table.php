<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateControlesPesosMuestrasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('controles_pesos_muestras', function (Blueprint $table) {
            $table->id();

             //INFO
             $table->date('fecha');
             $table->string('turno')->nullable();
             $table->string('especie')->nullable();
             $table->integer('especie_id');
             $table->string('exportadora')->nullable();
             $table->integer('exportadora_id');
             $table->string('planta')->nullable();

             $table->string('embalaje')->nullable();
             $table->integer('embalaje_id');
             $table->string('etiqueta')->nullable();
             $table->decimal('peso_std', 5,1)->nullable();
             $table->integer('tara_gramos')->nullable();

             $table->string('hora')->nullable();
             $table->integer('peso_neto_gramos')->nullable();
             $table->integer('peso_bruto_gramos')->nullable();
             $table->decimal('peso_neto_kg', 10,2)->nullable();
             $table->decimal('peso_bruto_kg', 10,2)->nullable();

             $table->longText('observaciones')->nullable();
             $table->integer('numero');

             $table->unsignedBigInteger('control_peso_id');
             $table->foreign('control_peso_id')
                   ->references('id')
                   ->on('controles_pesos')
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
        Schema::dropIfExists('controles_pesos_muestras');
    }
}
