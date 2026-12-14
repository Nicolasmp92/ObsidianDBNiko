<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class Inspector extends Model
{

    protected $table = 'data_inspectores';

    protected $fillable = ['nombre', 'estado'];

}
