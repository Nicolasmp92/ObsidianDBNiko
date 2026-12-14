<?php

namespace App\Models\Exportadoras;

use Illuminate\Database\Eloquent\Model;

class ExportadoraContratista extends Model
{

    protected $table = 'exportadoras_contratistas';


    protected $fillable = [
        'nombre', 'estado', 'exportadora_id',
    ];





    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');

    }



}
