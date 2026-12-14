<?php

namespace App\Models\Productores;

use App\Models\Exportadoras\Exportadora;
use Illuminate\Database\Eloquent\Model;

class ProductorEmail extends Model
{

    protected $table       = 'productores_emails';

    protected $fillable    = ['destinatario', 'email', 'estado', 'exportadora', 'exportadora_id', 'productor', 'productor_id'];



    public function Productor()
    {

        return $this->belongsTo(Productor::class, 'productor_id');
    }


    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');
    }


}
