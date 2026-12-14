<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class Termografo extends Model
{

    protected $table = 'data_termografos';

    protected $fillable = ['nombre', 'estado'];


}
