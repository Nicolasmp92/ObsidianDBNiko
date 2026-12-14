<?php



namespace App\Models\Productores;


use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use Illuminate\Database\Eloquent\Model;



class ProductorEspecieVariedad extends Model
{

    protected $table    = 'productores_especies_variedades';



    protected $fillable = ['especie_id', 'variedad_id', 'variedad', 'productor_id'];





    public function Productor()
    {

        return $this->belongsTo(Productor::class, 'productor_id');

    }



    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }





    public function Variedad()
    {

        return $this->belongsTo(Variedad::class, 'variedad_id');

    }




}

