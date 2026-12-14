<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDagenProcesosImagenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dagen_procesos_imagenes', function (Blueprint $table) {
            $table->id();

             //DATOS
             $table->string('imagenes')->nullable();
             $table->string('descripcion')->nullable();
             $table->integer('embalaje_id');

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
        Schema::dropIfExists('dagen_procesos_imagenes');
    }
}
