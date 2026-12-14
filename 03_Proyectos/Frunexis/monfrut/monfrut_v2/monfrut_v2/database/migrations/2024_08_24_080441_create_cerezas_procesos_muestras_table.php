<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCerezasProcesosMuestrasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cerezas_procesos_muestras', function (Blueprint $table) {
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
            $table->string('lote')->nullable();
            $table->string('hora')->nullable();
            $table->string('calibre')->nullable();
            $table->integer('numero_frutos');
            $table->string('nota_apertura')->nullable();
            $table->string('nota_embalaje')->nullable();
            $table->string('embalaje')->nullable();
            $table->string('etiqueta')->nullable();
            $table->string('categoria')->nullable();
            $table->string('temperatura')->nullable();
            $table->decimal('peso_neto', 5,1)->nullable();
            $table->string('numero_salida')->nullable();


            //CALIDAD
            $table->integer('manchas')->nullable();
            $table->decimal('manchas_porcent', 5,2)->nullable();
            $table->integer('dobles')->nullable();
            $table->decimal('dobles_porcent', 5,2)->nullable();
            $table->integer('cicatrizadas')->nullable();
            $table->decimal('cicatrizadas_porcent', 5,2)->nullable();
            $table->integer('russet')->nullable();
            $table->decimal('russet_porcent', 5,2)->nullable();
            $table->integer('ausencia_pedicelo')->nullable();
            $table->decimal('ausencia_pedicelo_porcent', 5,2)->nullable();
            $table->integer('golpe_sol')->nullable();
            $table->decimal('golpe_sol_porcent', 5,2)->nullable();
            $table->integer('deformes')->nullable();
            $table->decimal('deformes_porcent', 5,2)->nullable();
            $table->integer('sutura_completa')->nullable();
            $table->decimal('sutura_completa_porcent', 5,2)->nullable();
            $table->integer('falta_color')->nullable();
            $table->decimal('falta_color_porcent', 5,2)->nullable();
            $table->integer('precalibre')->nullable();
            $table->decimal('precalibre_porcent', 5,2)->nullable();
            $table->integer('sobre_calibre')->nullable();
            $table->decimal('sobre_calibre_porcent', 5,2)->nullable();
            $table->integer('resto_floral')->nullable();
            $table->decimal('resto_floral_porcent', 5,2)->nullable();
            $table->integer('otros_calidad')->nullable();
            $table->decimal('otros_calidad_porcent', 5,2)->nullable();
            $table->integer('sum_calidad')->nullable();
            $table->decimal('sum_calidad_porcent', 5,2)->nullable();
            $table->string('nota_calidad')->nullable();

            //CONDICION
            $table->integer('deshidratacion_pedicelo')->nullable();
            $table->decimal('deshidratacion_pedicelo_porcent', 5,2)->nullable();
            $table->integer('deshidratacion_pedicelo_severa')->nullable();
            $table->decimal('deshidratacion_pedicelo_severa_porcent', 5,2)->nullable();
            $table->integer('blandos')->nullable();
            $table->decimal('blandos_porcent', 5,2)->nullable();
            $table->integer('machucones')->nullable();
            $table->decimal('machucones_porcent', 5,2)->nullable();
            $table->integer('partiduras_longitudinal')->nullable();
            $table->decimal('partiduras_longitudinal_porcent', 5,2)->nullable();
            $table->integer('partidura_media_luna')->nullable();
            $table->decimal('partidura_media_luna_porcent', 5,2)->nullable();
            $table->integer('partidura_apical')->nullable();
            $table->decimal('partidura_apical_porcent', 5,2)->nullable();
            $table->integer('pitting')->nullable();
            $table->decimal('pitting_porcent', 5,2)->nullable();
            $table->integer('deshidratacion')->nullable();
            $table->decimal('deshidratacion_porcent', 5,2)->nullable();
            $table->integer('pudriciones')->nullable();
            $table->decimal('pudriciones_porcent', 5,2)->nullable();
            $table->integer('heridas')->nullable();
            $table->decimal('heridas_porcent', 5,2)->nullable();
            $table->integer('dano_pajaros')->nullable();
            $table->decimal('dano_pajaros_porcent', 5,2)->nullable();
            $table->integer('dano_insectos')->nullable();
            $table->decimal('dano_insectos_porcent', 5,2)->nullable();
            $table->integer('residuos')->nullable();
            $table->decimal('residuos_porcent', 5,2)->nullable();
            $table->integer('presencia_insectos')->nullable();
            $table->decimal('presencia_insectos_porcent', 5,2)->nullable();
            $table->integer('otros_condicion')->nullable();
            $table->decimal('otros_condicion_porcent', 5,2)->nullable();
            $table->integer('sum_condicion')->nullable();
            $table->decimal('sum_condicion_porcent', 5,2)->nullable();
            $table->string('nota_condicion')->nullable();

            //OTROS
            $table->longText('observaciones')->nullable();
            $table->string('brix')->nullable();
            $table->integer('embalaje_id');

            $table->unsignedBigInteger('proceso_id');
            $table->foreign('proceso_id')
                  ->references('id')
                  ->on('cerezas_procesos')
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
        Schema::dropIfExists('cerezas_procesos_muestras');
    }
}
