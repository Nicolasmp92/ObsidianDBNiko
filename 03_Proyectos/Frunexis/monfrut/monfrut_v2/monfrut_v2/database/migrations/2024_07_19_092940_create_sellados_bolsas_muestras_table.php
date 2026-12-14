<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelladosBolsasMuestrasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sellados_bolsas_muestras', function (Blueprint $table) {
            $table->id();

            //INFO
            $table->date('fecha');
            $table->string('turno')->nullable();
            $table->string('especie')->nullable();
            $table->integer('especie_id');
            $table->string('exportadora')->nullable();
            $table->integer('exportadora_id');
            $table->string('planta')->nullable();

            $table->string('embalaje')->nullable();
            $table->integer('embalaje_id');
            $table->string('etiqueta')->nullable();
            $table->decimal('peso_std', 5,1)->nullable();
            $table->string('tipo_transporte')->nullable();

            $table->string('hora')->nullable();
            $table->string('numero_selladora')->nullable();
            $table->string('calificacion')->nullable();
            $table->longText('observaciones')->nullable();
            $table->integer('numero');

            $table->unsignedBigInteger('sellado_id');
            $table->foreign('sellado_id')
                  ->references('id')
                  ->on('sellados_bolsas')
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
        Schema::dropIfExists('sellados_bolsas_muestras');
    }
}
