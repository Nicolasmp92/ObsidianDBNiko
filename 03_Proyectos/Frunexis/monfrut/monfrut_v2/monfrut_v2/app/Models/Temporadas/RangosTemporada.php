<?php

namespace App\Models\Temporadas;

use Illuminate\Database\Eloquent\Model;

class RangosTemporada extends Model
{

    protected $table = 'temporadas_rangos';

    protected $fillable = ['fecha_inicio', 'fecha_termino', 'temporada'];

    protected $dates = ['fecha_inicio', 'fecha_termino'];


}
