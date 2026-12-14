<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCerezasRecepcionesMuestrasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cerezas_recepciones_muestras', function (Blueprint $table) {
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
            $table->decimal('peso_muestra', 10,2);

            //CALIDAD
            $table->integer('falta_color')->nullable();
            $table->decimal('falta_color_porcent', 5,2)->nullable();
            $table->integer('deformes')->nullable();
            $table->decimal('deformes_porcent', 5,2)->nullable();
            $table->integer('frutos_dobles')->nullable();
            $table->decimal('frutos_dobles_porcent', 5,2)->nullable();
            $table->integer('golpe_sol')->nullable();
            $table->decimal('golpe_sol_porcent', 5,2)->nullable();
            $table->integer('manchas')->nullable();
            $table->decimal('manchas_porcent', 5,2)->nullable();
            $table->integer('precalibre')->nullable();
            $table->decimal('precalibre_porcent', 5,2)->nullable();
            $table->integer('russet')->nullable();
            $table->decimal('russet_porcent', 5,2)->nullable();
            $table->integer('sutura_completa')->nullable();
            $table->decimal('sutura_completa_porcent', 5,2)->nullable();
            $table->integer('otros_calidad')->nullable();
            $table->decimal('otros_calidad_porcent', 5,2)->nullable();
            $table->integer('sum_calidad')->nullable();
            $table->decimal('sum_calidad_porcent', 5,2)->nullable();
            $table->string('nota_calidad')->nullable();

            //CONDICION
            $table->integer('ausencia_pedicelo')->nullable();
            $table->decimal('ausencia_pedicelo_porcent', 5,2)->nullable();
            $table->integer('chanchito_blanco')->nullable();
            $table->decimal('chanchito_blanco_porcent', 5,2)->nullable();
            $table->integer('dano_insecto')->nullable();
            $table->decimal('dano_insecto_porcent', 5,2)->nullable();
            $table->integer('dano_pajaro')->nullable();
            $table->decimal('dano_pajaro_porcent', 5,2)->nullable();
            $table->integer('dano_polilla')->nullable();
            $table->decimal('dano_polilla_porcent', 5,2)->nullable();
            $table->integer('dano_tijereta')->nullable();
            $table->decimal('dano_tijereta_porcent', 5,2)->nullable();
            $table->integer('dano_trips')->nullable();
            $table->decimal('dano_trips_porcent', 5,2)->nullable();
            $table->integer('dano_drosophila')->nullable();
            $table->decimal('dano_drosophila_porcent', 5,2)->nullable();
            $table->integer('deshidratacion')->nullable();
            $table->decimal('deshidratacion_porcent', 5,2)->nullable();
            $table->integer('deshidratacion_pedicelo')->nullable();
            $table->decimal('deshidratacion_pedicelo_porcent', 5,2)->nullable();
            $table->integer('escama')->nullable();
            $table->decimal('escama_porcent', 5,2)->nullable();
            $table->integer('blandos')->nullable();
            $table->decimal('blandos_porcent', 5,2)->nullable();
            $table->integer('heridas')->nullable();
            $table->decimal('heridas_porcent', 5,2)->nullable();
            $table->integer('herida_cicatrizada')->nullable();
            $table->decimal('herida_cicatrizada_porcent', 5,2)->nullable();
            $table->integer('machucon')->nullable();
            $table->decimal('machucon_porcent', 5,2)->nullable();
            $table->integer('partiduras')->nullable();
            $table->decimal('partiduras_porcent', 5,2)->nullable();
            $table->integer('piel_lagarto')->nullable();
            $table->decimal('piel_lagarto_porcent', 5,2)->nullable();
            $table->integer('pitting')->nullable();
            $table->decimal('pitting_porcent', 5,2)->nullable();
            $table->integer('pudricion')->nullable();
            $table->decimal('pudricion_porcent', 5,2)->nullable();
            $table->integer('residuos')->nullable();
            $table->decimal('residuos_porcent', 5,2)->nullable();
            $table->integer('otros_condicion')->nullable();
            $table->decimal('otros_condicion_porcent', 5,2)->nullable();
            $table->integer('descuento_extra')->nullable();
            $table->decimal('descuento_extra_porcent', 5,2)->nullable();
            $table->string('descuento_extra_nombre')->nullable();

            $table->integer('sum_condicion')->nullable();
            $table->decimal('sum_condicion_porcent', 5,2)->nullable();
            $table->string('nota_condicion')->nullable();

            //OTROS
            $table->longText('observaciones')->nullable();
            $table->integer('exportable')->nullable();
            $table->decimal('exportable_porcent', 5,2)->nullable();
            $table->integer('comercial')->nullable();
            $table->decimal('comercial_porcent', 5,2)->nullable();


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
        Schema::dropIfExists('cerezas_recepciones_muestras');
    }
}
