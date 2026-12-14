<?php

namespace App\Models\PreSif;

use Illuminate\Database\Eloquent\Model;

class CerezasPreSif extends Model
{

    protected $table = 'cerezas_pre_sif';


    protected $fillable = ['fecha_proceso', 'turno'];


    protected $dates = ['fecha_proceso'];


}
