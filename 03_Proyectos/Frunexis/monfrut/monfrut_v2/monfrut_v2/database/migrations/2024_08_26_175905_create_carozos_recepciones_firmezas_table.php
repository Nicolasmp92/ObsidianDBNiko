<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarozosRecepcionesFirmezasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carozos_recepciones_firmezas', function (Blueprint $table) {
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

            //DETALLE
            $table->integer('muestra')->nullable();
            $table->integer('color_cubrimiento')->nullable();
            $table->string('color_fondo')->nullable();
            $table->decimal('firmeza_hombros', 5,1)->nullable();
            $table->decimal('mejilla_1', 5,1)->nullable();
            $table->decimal('mejilla_2', 5,1)->nullable();
            $table->decimal('firmeza_punta', 5,1)->nullable();
            $table->decimal('firmeza_sutura', 5,1)->nullable();
            $table->decimal('brix', 5,1)->nullable();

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
        Schema::dropIfExists('carozos_recepciones_firmezas');
    }
}
