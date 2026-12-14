<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemperaturasProductosTerminadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temperaturas_productos_terminados', function (Blueprint $table) {
            $table->id();

            $table->date('fecha');
            $table->date('fecha_embalaje');
            $table->integer('especie_id');
            $table->string('especie')->nullable();
            $table->integer('exportadora_id');
            $table->string('exportadora')->nullable();
            $table->string('csg')->nullable();
            $table->string('campo')->nullable();
            $table->integer('campo_id');
            $table->string('productor_id');
            $table->string('productor')->nullable();
            $table->integer('variedad_id');
            $table->string('variedad')->nullable();
            $table->string('hora')->nullable();
            $table->integer('embalaje_id')->nullable();
            $table->string('embalaje')->nullable();
            $table->string('etiqueta')->nullable();

            $table->integer('numero_camara')->nullable();
            $table->decimal('temperatura_ambiente', 5,1)->nullable();
            $table->string('numero_pallet')->nullable();
            $table->decimal('temperatura_pulpa', 5,1)->nullable();
            $table->decimal('humedad_relativa', 5,1)->nullable();

            $table->longText('observaciones')->nullable();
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
        Schema::dropIfExists('temperaturas_productos_terminados');
    }
}
