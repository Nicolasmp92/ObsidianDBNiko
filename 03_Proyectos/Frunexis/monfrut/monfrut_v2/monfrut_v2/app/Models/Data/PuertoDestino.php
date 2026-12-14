<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class PuertoDestino extends Model
{

    protected $table = 'data_puertos_destinos';

    protected $fillable = ['puerto', 'destino', 'estado'];


}
