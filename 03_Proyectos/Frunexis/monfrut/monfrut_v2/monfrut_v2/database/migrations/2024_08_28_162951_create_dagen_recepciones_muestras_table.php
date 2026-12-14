<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDagenRecepcionesMuestrasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dagen_recepciones_muestras', function (Blueprint $table) {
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

            $table->integer('numero');
            $table->integer('peso_muestra')->nullable();

            //CALIDAD
            $table->integer('fondo_verde')->nullable();
            $table->decimal('fondo_verde_porcent', 5,2)->nullable();
            $table->integer('cuerudo_severo')->nullable();
            $table->decimal('cuerudo_severo_porcent', 5,2)->nullable();
            $table->integer('falta_cubrimiento')->nullable();
            $table->decimal('falta_cubrimiento_porcent', 5,2)->nullable();
            $table->integer('deformes')->nullable();
            $table->decimal('deformes_porcent', 5,2)->nullable();
            $table->integer('dobles')->nullable();
            $table->decimal('dobles_porcent', 5,2)->nullable();
            $table->integer('manchas')->nullable();
            $table->decimal('manchas_porcent', 5,2)->nullable();
            $table->integer('roce')->nullable();
            $table->decimal('roce_porcent', 5,2)->nullable();
            $table->integer('golpe_sol')->nullable();
            $table->decimal('golpe_sol_porcent', 5,2)->nullable();
            $table->integer('russet')->nullable();
            $table->decimal('russet_porcent', 5,2)->nullable();
            $table->integer('pre_calibre')->nullable();
            $table->decimal('pre_calibre_porcent', 5,2)->nullable();
            $table->integer('goma_externa')->nullable();
            $table->decimal('goma_externa_porcent', 5,2)->nullable();
            $table->integer('otros_calidad')->nullable();
            $table->decimal('otros_calidad_porcent', 5,2)->nullable();
            $table->integer('sum_calidad')->nullable();
            $table->decimal('sum_calidad_porcent', 5,2)->nullable();
            $table->string('nota_calidad')->nullable();

            //CONDICION
            $table->integer('ausencia_pedunculo')->nullable();
            $table->decimal('ausencia_pedunculo_porcent', 5,2)->nullable();
            $table->integer('dano_polilla')->nullable();
            $table->decimal('dano_polilla_porcent', 5,2)->nullable();
            $table->integer('deshidratacion')->nullable();
            $table->decimal('deshidratacion_porcent', 5,2)->nullable();
            $table->integer('desgarro_peduncular')->nullable();
            $table->decimal('desgarro_peduncular_porcent', 5,2)->nullable();
            $table->integer('escama_san_jose')->nullable();
            $table->decimal('escama_san_jose_porcent', 5,2)->nullable();
            $table->integer('sobremadurez')->nullable();
            $table->decimal('sobremadurez_porcent', 5,2)->nullable();
            $table->integer('fruta_blanda')->nullable();
            $table->decimal('fruta_blanda_porcent', 5,2)->nullable();
            $table->integer('partidura')->nullable();
            $table->decimal('partidura_porcent', 5,2)->nullable();
            $table->integer('sutura_abierta')->nullable();
            $table->decimal('sutura_abierta_porcent', 5,2)->nullable();
            $table->integer('herida_abierta')->nullable();
            $table->decimal('herida_abierta_porcent', 5,2)->nullable();
            $table->integer('herida_cicatrizada')->nullable();
            $table->decimal('herida_cicatrizada_porcent', 5,2)->nullable();
            $table->integer('machucon')->nullable();
            $table->decimal('machucon_porcent', 5,2)->nullable();
            $table->integer('pudricion')->nullable();
            $table->decimal('pudricion_porcent', 5,2)->nullable();
            $table->integer('residuo')->nullable();
            $table->decimal('residuo_porcent', 5,2)->nullable();
            $table->integer('hombros_blandos')->nullable();
            $table->decimal('hombros_blandos_porcent', 5,2)->nullable();
            $table->integer('quemado_sol')->nullable();
            $table->decimal('quemado_sol_porcent', 5,2)->nullable();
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
            $table->string('tipo')->nullable();


            $table->unsignedBigInteger('recepcion_id');
            $table->foreign('recepcion_id')
                ->references('id')
                ->on('dagen_recepciones')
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
        Schema::dropIfExists('dagen_recepciones_muestras');
    }
}
