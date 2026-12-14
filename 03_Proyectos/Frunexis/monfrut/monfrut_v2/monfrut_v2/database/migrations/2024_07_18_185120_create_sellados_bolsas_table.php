<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelladosBolsasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sellados_bolsas', function (Blueprint $table) {
            $table->id();

            $table->date('fecha');
            $table->string('turno')->nullable();
            $table->string('especie')->nullable();
            $table->integer('especie_id');
            $table->string('exportadora')->nullable();
            $table->integer('exportadora_id');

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
        Schema::dropIfExists('sellados_bolsas');
    }
}
