<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemperaturasControlPackingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temperaturas_control_packing', function (Blueprint $table) {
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

            $table->decimal('temp_ambiente_packing', 5,1)->nullable();
            $table->decimal('temp_agua_vaciado', 5,1)->nullable();
            $table->decimal('temp_agua_corta_pedicelo', 5,1)->nullable();
            $table->decimal('temp_agua_fungicida', 5,1)->nullable();
            $table->decimal('temp_pulpa_trypack_1', 5,1)->nullable();
            $table->decimal('temp_pulpa_trypack_2', 5,1)->nullable();
            $table->decimal('temp_pulpa_trypack_3', 5,1)->nullable();
            $table->decimal('temp_pulpa_trypack_4', 5,1)->nullable();
            $table->decimal('temp_pulpa_trypack_5', 5,1)->nullable();
            $table->decimal('temp_pulpa_trypack_6', 5,1)->nullable();
            $table->decimal('temp_pulpa_sellado_1', 5,1)->nullable();
            $table->decimal('temp_pulpa_sellado_2', 5,1)->nullable();
            $table->decimal('temp_pulpa_sellado_3', 5,1)->nullable();
            $table->decimal('temp_pulpa_sellado_4', 5,1)->nullable();
            $table->decimal('temp_pulpa_sellado_5', 5,1)->nullable();
            $table->decimal('temp_ambiente_sellado', 5,1)->nullable();
            $table->decimal('temp_ambiente_paletizado', 5,1)->nullable();
            $table->decimal('humedad_relativa_paletizado', 5,1)->nullable();
            $table->decimal('temp_pulpa_paletizado_1', 5,1)->nullable();
            $table->decimal('temp_pulpa_paletizado_2', 5,1)->nullable();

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
        Schema::dropIfExists('temperaturas_control_packing');
    }
}
