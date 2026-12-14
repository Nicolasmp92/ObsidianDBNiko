<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDagenProcesosDescartesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dagen_procesos_descartes', function (Blueprint $table) {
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
             $table->integer('heridas_cicatrizadas')->nullable();
             $table->decimal('heridas_cicatrizadas_porcent', 5,2)->nullable();
             $table->integer('bajo_calibre')->nullable();
             $table->decimal('bajo_calibre_porcent', 5,2)->nullable();
             $table->integer('sobre_calibre')->nullable();
             $table->decimal('sobre_calibre_porcent', 5,2)->nullable();
             $table->integer('cajas_bajo_peso')->nullable();
             $table->decimal('cajas_bajo_peso_porcent', 5,2)->nullable();
             $table->integer('otros_calidad')->nullable();
             $table->decimal('otros_calidad_porcent', 5,2)->nullable();
             $table->integer('sum_calidad')->nullable();
             $table->decimal('sum_calidad_porcent', 5,2)->nullable();

             //CONDICION
             $table->integer('ausencia_pedunculo')->nullable();
             $table->decimal('ausencia_pedunculo_porcent', 5,2)->nullable();
             $table->integer('deshidratacion')->nullable();
             $table->decimal('deshidratacion_porcent', 5,2)->nullable();
             $table->integer('desgarro_peduncular')->nullable();
             $table->decimal('desgarro_peduncular_porcent', 5,2)->nullable();
             $table->integer('fruta_blanda')->nullable();
             $table->decimal('fruta_blanda_porcent', 5,2)->nullable();
             $table->integer('sobremadurez')->nullable();
             $table->decimal('sobremadurez_porcent', 5,2)->nullable();
             $table->integer('goma_externa')->nullable();
             $table->decimal('goma_externa_porcent', 5,2)->nullable();
             $table->integer('grieta_crecimiento')->nullable();
             $table->decimal('grieta_crecimiento_porcent', 5,2)->nullable();
             $table->integer('herida_abierta')->nullable();
             $table->decimal('herida_abierta_porcent', 5,2)->nullable();
             $table->integer('machucones')->nullable();
             $table->decimal('machucones_porcent', 5,2)->nullable();
             $table->integer('partidura')->nullable();
             $table->decimal('partidura_porcent', 5,2)->nullable();
             $table->integer('sutura_abierta')->nullable();
             $table->decimal('sutura_abierta_porcent', 5,2)->nullable();
             $table->integer('pudriciones')->nullable();
             $table->decimal('pudriciones_porcent', 5,2)->nullable();
             $table->integer('residuos_quimicos')->nullable();
             $table->decimal('residuos_quimicos_porcent', 5,2)->nullable();
             $table->integer('dano_insectos')->nullable();
             $table->decimal('dano_insectos_porcent', 5,2)->nullable();
             $table->integer('hombros_blandos')->nullable();
             $table->decimal('hombros_blandos_porcent', 5,2)->nullable();
             $table->integer('quemado_sol')->nullable();
             $table->decimal('quemado_sol_porcent', 5,2)->nullable();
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
        Schema::dropIfExists('dagen_procesos_descartes');
    }
}
