<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class RolUser extends Model
{

    protected $table = 'data_rol_users';

    protected $fillable = ['rol', 'estado'];


}
