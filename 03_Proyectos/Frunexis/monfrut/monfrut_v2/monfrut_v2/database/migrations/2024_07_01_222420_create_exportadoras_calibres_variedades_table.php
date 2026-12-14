<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExportadorasCalibresVariedadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exportadoras_calibres_variedades', function (Blueprint $table) {
            $table->id();

            $table->string('nombre');
            $table->string('serie')->nullable();
            $table->string('color')->nullable();
            $table->integer('numero_orden')->nullable();
            $table->decimal('rango_min', 10,2);
            $table->decimal('rango_max', 10,2);
            $table->string('tipo_medicion');
            $table->integer('especie_id');
            $table->integer('variedad_id');
            $table->string('estado');

            $table->unsignedBigInteger('exportadora_id');
            $table->foreign('exportadora_id')
                  ->references('id')
                  ->on('exportadoras')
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
        Schema::dropIfExists('exportadoras_calibres_variedades');
    }
}
