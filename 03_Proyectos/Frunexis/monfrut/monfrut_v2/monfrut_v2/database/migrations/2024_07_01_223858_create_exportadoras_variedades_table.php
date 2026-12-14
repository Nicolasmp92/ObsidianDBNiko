<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExportadorasVariedadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exportadoras_variedades', function (Blueprint $table) {
            $table->id();

            $table->string('especie');
            $table->integer('especie_id');
            $table->string('variedad');
            $table->integer('variedad_id');
            $table->string('exportadora');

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
        Schema::dropIfExists('exportadoras_variedades');
    }
}
