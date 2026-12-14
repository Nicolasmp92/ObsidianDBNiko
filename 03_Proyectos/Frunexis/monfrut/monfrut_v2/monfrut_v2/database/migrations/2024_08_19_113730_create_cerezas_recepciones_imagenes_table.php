<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCerezasRecepcionesImagenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cerezas_recepciones_imagenes', function (Blueprint $table) {
            $table->id();

            //DATOS
            $table->integer('numero');
            $table->string('imagen')->nullable();
            $table->string('descripcion')->nullable();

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
        Schema::dropIfExists('cerezas_recepciones_imagenes');
    }
}
