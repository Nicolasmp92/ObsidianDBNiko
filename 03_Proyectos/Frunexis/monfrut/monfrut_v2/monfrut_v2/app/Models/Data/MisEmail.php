<?php

namespace App\Models\Data;

use Illuminate\Database\Eloquent\Model;

class MisEmail extends Model
{

    protected $table = 'data_mis_emails';

    protected $fillable = ['nombre', 'email', 'estado'];


}
