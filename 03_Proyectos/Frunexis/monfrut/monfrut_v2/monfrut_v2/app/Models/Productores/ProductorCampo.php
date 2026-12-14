<?php

namespace App\Models\Productores;

use App\Models\Exportadoras\Exportadora;
use Illuminate\Database\Eloquent\Model;

class ProductorCampo extends Model
{

    protected $table = 'productores_campos';


    protected $fillable = ['nombre', 'csg', 'ggn', 'estado', 'exportadora', 'exportadora_id', 'productor', 'productor_id'];



    public function Productor()
    {

        return $this->belongsTo(Productor::class, 'productor_id');
    }


    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');
    }





}
