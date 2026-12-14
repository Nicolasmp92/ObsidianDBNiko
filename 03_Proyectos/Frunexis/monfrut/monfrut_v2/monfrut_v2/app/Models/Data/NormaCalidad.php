<?php



namespace App\Models\Data;

use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use Illuminate\Database\Eloquent\Model;



class NormaCalidad extends Model
{

    protected $table    = 'data_norma_calidades';


    protected $fillable = ['nombre', 'documento', 'estado', 'embalaje', 'embalaje_id', 'especie_id', 'especie', 'exportadora_id', 'exportadora'];




    public function Especie()
    {

        return $this->belongsTo(Especie::class, 'especie_id');

    }


    public function Exportadora()
    {

        return $this->belongsTo(Exportadora::class, 'exportadora_id');
    }



    public function Embalaje()
    {

        return $this->belongsTo(ExportadoraEmbalaje::class, 'embalaje_id');
    }







}

