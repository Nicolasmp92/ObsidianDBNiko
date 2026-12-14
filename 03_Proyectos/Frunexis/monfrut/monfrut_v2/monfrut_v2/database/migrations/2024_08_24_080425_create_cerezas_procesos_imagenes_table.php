<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCerezasProcesosImagenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cerezas_procesos_imagenes', function (Blueprint $table) {
            $table->id();

            //DATOS
            $table->string('imagenes')->nullable();
            $table->string('descripcion')->nullable();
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
        Schema::dropIfExists('cerezas_procesos_imagenes');
    }
}
