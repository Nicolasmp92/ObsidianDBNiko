<?php

namespace App\Models\Hidrocooler;

use Illuminate\Database\Eloquent\Model;

class Hidrocooler extends Model
{


    protected $table = 'hidrocooler';


    protected $fillable = [
        'temporada', 'fecha', 'responsable', 'fecha_revision', 'turno', 'producto_cloro', 'producto_cloro_gasto', 'producto_acido', 'producto_acido_gasto',
        'producto_fungicida', 'producto_fungicida_gasto', 'observaciones',

    ];


    protected $dates = ['fecha', 'fecha_revision'];



}
