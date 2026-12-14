<?php

namespace App\Models\Exportadoras;

use Illuminate\Database\Eloquent\Model;

class Exportadora extends Model
{

    protected $table = 'exportadoras';



    protected $fillable = ['nombre', 'rut', 'persona_contacto', 'telefono_contacto', 'email_contacto', 'logo', 'estado'];











    //QUERY SCOPE
    public function scopeExportadora($query, $Requestexport)
    {
        if($Requestexport)

        return $query->where('id', '=', $Requestexport);
    }


}
