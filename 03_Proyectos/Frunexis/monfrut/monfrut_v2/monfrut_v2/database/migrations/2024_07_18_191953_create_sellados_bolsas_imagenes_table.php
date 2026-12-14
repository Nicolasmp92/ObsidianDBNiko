<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelladosBolsasImagenesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sellados_bolsas_imagenes', function (Blueprint $table) {
            $table->id();

            $table->string('imagenes')->nullable();
            $table->string('descripcion')->nullable();
            $table->integer('embalaje_id');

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
        Schema::dropIfExists('sellados_bolsas_imagenes');
    }
}
