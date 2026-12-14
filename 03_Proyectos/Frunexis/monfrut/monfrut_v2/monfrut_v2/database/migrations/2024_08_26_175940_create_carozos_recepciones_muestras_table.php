<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarozosRecepcionesMuestrasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carozos_recepciones_muestras', function (Blueprint $table) {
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
             $table->integer('frutos_muestra')->nullable();

             //CALIDAD
             $table->integer('falta_cubrimiento')->nullable();
             $table->decimal('falta_cubrimiento_porcent', 5,2)->nullable();
             $table->integer('deformes')->nullable();
             $table->decimal('deformes_porcent', 5,2)->nullable();
             $table->integer('manchas')->nullable();
             $table->decimal('manchas_porcent', 5,2)->nullable();
             $table->integer('golpe_sol')->nullable();
             $table->decimal('golpe_sol_porcent', 5,2)->nullable();
             $table->integer('russet')->nullable();
             $table->decimal('russet_porcent', 5,2)->nullable();
             $table->integer('precalibre')->nullable();
             $table->decimal('precalibre_porcent', 5,2)->nullable();
             $table->integer('roce')->nullable();
             $table->decimal('roce_porcent', 5,2)->nullable();
             $table->integer('fondo_verde')->nullable();
             $table->decimal('fondo_verde_porcent', 5,2)->nullable();
             $table->integer('virosis')->nullable();
             $table->decimal('virosis_porcent', 5,2)->nullable();
             $table->integer('goma_externa')->nullable();
             $table->decimal('goma_externa_porcent', 5,2)->nullable();
             $table->integer('inking')->nullable();
             $table->decimal('inking_porcent', 5,2)->nullable();
             $table->integer('otros_calidad')->nullable();
             $table->decimal('otros_calidad_porcent', 5,2)->nullable();
             $table->integer('sum_calidad')->nullable();
             $table->decimal('sum_calidad_porcent', 5,2)->nullable();
             $table->string('nota_calidad')->nullable();

             //CONDICION
             $table->integer('chanchito_blanco')->nullable();
             $table->decimal('chanchito_blanco_porcent', 5,2)->nullable();
             $table->integer('dano_polilla')->nullable();
             $table->decimal('dano_polilla_porcent', 5,2)->nullable();
             $table->integer('deshidratacion')->nullable();
             $table->decimal('deshidratacion_porcent', 5,2)->nullable();
             $table->integer('escamas')->nullable();
             $table->decimal('escamas_porcent', 5,2)->nullable();
             $table->integer('heridas')->nullable();
             $table->decimal('heridas_porcent', 5,2)->nullable();
             $table->integer('heridas_cicatrizadas')->nullable();
             $table->decimal('heridas_cicatrizadas_porcent', 5,2)->nullable();
             $table->integer('machucones')->nullable();
             $table->decimal('machucones_porcent', 5,2)->nullable();
             $table->integer('pudricion')->nullable();
             $table->decimal('pudricion_porcent', 5,2)->nullable();
             $table->integer('residuos_productos')->nullable();
             $table->decimal('residuos_productos_porcent', 5,2)->nullable();
             $table->integer('fruta_blanda')->nullable();
             $table->decimal('fruta_blanda_porcent', 5,2)->nullable();
             $table->integer('desgarro_peduncular')->nullable();
             $table->decimal('desgarro_peduncular_porcent', 5,2)->nullable();
             $table->integer('quemadura_sol')->nullable();
             $table->decimal('quemadura_sol_porcent', 5,2)->nullable();
             $table->integer('carozo_partido')->nullable();
             $table->decimal('carozo_partido_porcent', 5,2)->nullable();
             $table->integer('grieta_crecimiento')->nullable();
             $table->decimal('grieta_crecimiento_porcent', 5,2)->nullable();
             $table->integer('dano_trips')->nullable();
             $table->decimal('dano_trips_porcent', 5,2)->nullable();
             $table->integer('hombros_blandos')->nullable();
             $table->decimal('hombros_blandos_porcent', 5,2)->nullable();
             $table->integer('punta_blanda')->nullable();
             $table->decimal('punta_blanda_porcent', 5,2)->nullable();
             $table->integer('sutura_abierta')->nullable();
             $table->decimal('sutura_abierta_porcent', 5,2)->nullable();
             $table->integer('otros_condicion')->nullable();
             $table->decimal('otros_condicion_porcent', 5,2)->nullable();
             $table->integer('descuento_extra')->nullable();
             $table->decimal('descuento_extra_porcent', 5,2)->nullable();
             $table->integer('descuento_extra_nombre')->nullable();
             $table->decimal('sum_condicion', 5,2)->nullable();
             $table->integer('sum_condicion_porcent')->nullable();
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
        Schema::dropIfExists('carozos_recepciones_muestras');
    }
}
