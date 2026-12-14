<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarozosProcesosDescartesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carozos_procesos_descartes', function (Blueprint $table) {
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
            $table->integer('numero_frutos');
            $table->string('lote')->nullable();
            $table->string('hora')->nullable();
            $table->string('tipo_descarte')->nullable();
            $table->longText('observaciones')->nullable();


            //CALIDAD
            $table->integer('fondo_verde')->nullable();
            $table->decimal('fondo_verde_porcent', 5,2)->nullable();
            $table->integer('falta_cubrimiento')->nullable();
            $table->decimal('falta_cubrimiento_porcent', 5,2)->nullable();
            $table->integer('heridas_cicatrizadas')->nullable();
            $table->decimal('heridas_cicatrizadas_porcent', 5,2)->nullable();
            $table->integer('russet')->nullable();
            $table->decimal('russet_porcent', 5,2)->nullable();
            $table->integer('manchas_roce')->nullable();
            $table->decimal('manchas_roce_porcent', 5,2)->nullable();
            $table->integer('golpe_sol')->nullable();
            $table->decimal('golpe_sol_porcent', 5,2)->nullable();
            $table->integer('deformes')->nullable();
            $table->decimal('deformes_porcent', 5,2)->nullable();
            $table->integer('inking')->nullable();
            $table->decimal('inking_porcent', 5,2)->nullable();
            $table->integer('virosis')->nullable();
            $table->decimal('virosis_porcent', 5,2)->nullable();
            $table->integer('bajo_calibre')->nullable();
            $table->decimal('bajo_calibre_porcent', 5,2)->nullable();
            $table->integer('sobre_calibre')->nullable();
            $table->decimal('sobre_calibre_porcent', 5,2)->nullable();
            $table->integer('otros_calidad')->nullable();
            $table->decimal('otros_calidad_porcent', 5,2)->nullable();
            $table->integer('sum_calidad')->nullable();
            $table->decimal('sum_calidad_porcent', 5,2)->nullable();

            //CONDICION
            $table->integer('carozo_partido')->nullable();
            $table->decimal('carozo_partido_porcent', 5,2)->nullable();
            $table->integer('deshidratacion')->nullable();
            $table->decimal('deshidratacion_porcent', 5,2)->nullable();
            $table->integer('desgarro_peduncular')->nullable();
            $table->decimal('desgarro_peduncular_porcent', 5,2)->nullable();
            $table->integer('fruta_elastica')->nullable();
            $table->decimal('fruta_elastica_porcent', 5,2)->nullable();
            $table->integer('grieta_crecimiento')->nullable();
            $table->decimal('grieta_crecimiento_porcent', 5,2)->nullable();
            $table->integer('sutura_abierta')->nullable();
            $table->decimal('sutura_abierta_porcent', 5,2)->nullable();
            $table->integer('fruta_blanda')->nullable();
            $table->decimal('fruta_blanda_porcent', 5,2)->nullable();
            $table->integer('machucones')->nullable();
            $table->decimal('machucones_porcent', 5,2)->nullable();
            $table->integer('punta_blanda')->nullable();
            $table->decimal('punta_blanda_porcent', 5,2)->nullable();
            $table->integer('heridas')->nullable();
            $table->decimal('heridas_porcent', 5,2)->nullable();
            $table->integer('dano_insectos')->nullable();
            $table->decimal('dano_insectos_porcent', 5,2)->nullable();
            $table->integer('pudricion')->nullable();
            $table->decimal('pudricion_porcent', 5,2)->nullable();
            $table->integer('residuos_quimicos')->nullable();
            $table->decimal('residuos_quimicos_porcent', 5,2)->nullable();
            $table->integer('presencia_insectos')->nullable();
            $table->decimal('presencia_insectos_porcent', 5,2)->nullable();
            $table->integer('otros_condicion')->nullable();
            $table->decimal('otros_condicion_porcent', 5,2)->nullable();
            $table->integer('sum_condicion')->nullable();
            $table->decimal('sum_condicion_porcent', 5,2)->nullable();

            //OTROS
            $table->integer('exportable')->nullable();
            $table->decimal('exportable_porcent', 5,2)->nullable();
            $table->decimal('total_muestra', 5,2)->nullable();

            $table->unsignedBigInteger('proceso_id');
            $table->foreign('proceso_id')
                  ->references('id')
                  ->on('carozos_procesos')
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
        Schema::dropIfExists('carozos_procesos_descartes');
    }
}
