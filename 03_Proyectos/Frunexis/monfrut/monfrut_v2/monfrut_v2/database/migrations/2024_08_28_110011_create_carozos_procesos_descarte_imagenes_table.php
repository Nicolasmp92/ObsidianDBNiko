<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarozosProcesosDescarteImagenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carozos_procesos_descarte_imagenes', function (Blueprint $table) {
            $table->id();

             //DATOS
             $table->string('imagenes')->nullable();
             $table->string('descripcion')->nullable();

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
        Schema::dropIfExists('carozos_procesos_descarte_imagenes');
    }
}
