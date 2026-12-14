<?php

namespace App\Models\Temporadas;

use Illuminate\Database\Eloquent\Model;

class UsoTemporada extends Model
{

    protected $table = 'temporadas_usos';

    protected $fillable = ['fecha_inicio', 'fecha_termino', 'temporada'];

    protected $dates = ['fecha_inicio', 'fecha_termino'];


}
