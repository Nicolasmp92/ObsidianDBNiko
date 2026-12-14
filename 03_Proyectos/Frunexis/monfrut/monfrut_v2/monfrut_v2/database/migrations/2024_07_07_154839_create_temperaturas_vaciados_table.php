<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemperaturasVaciadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temperaturas_vaciados', function (Blueprint $table) {
            $table->id();

            $table->date('fecha');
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
            $table->string('lote')->nullable();

            $table->decimal('tiempo_vaciado_bins', 5,1)->nullable();
            $table->decimal('temp_salida_camara_1', 5,1)->nullable();
            $table->decimal('temp_salida_camara_2', 5,1)->nullable();
            $table->decimal('temp_salida_camara_3', 5,1)->nullable();
            $table->decimal('temp_salida_camara_4', 5,1)->nullable();
            $table->decimal('temp_salida_camara_5', 5,1)->nullable();
            $table->decimal('temp_cargar_linea_1', 5,1)->nullable();
            $table->decimal('temp_cargar_linea_2', 5,1)->nullable();
            $table->decimal('temp_cargar_linea_3', 5,1)->nullable();
            $table->decimal('temp_cargar_linea_4', 5,1)->nullable();
            $table->decimal('temp_cargar_linea_5', 5,1)->nullable();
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
        Schema::dropIfExists('temperaturas_vaciados');
    }
}
