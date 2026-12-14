<?php

namespace App\Models\Carozos\Recepciones;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;




class CarozosRecepcionFirmeza extends Model
{


    protected $table = 'carozos_recepciones_firmezas';


    protected $fillable = [

    //Informacion
    'temporada', 'codigo', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
    'variedad_id', 'variedad', 'fecha_cosecha', 'fecha_recepcion', 'fecha_inspeccion', 'lote', 'guia', 'bins', 'sdp', 'planta',

    //Calibre
    'numero', 'numero_muestra', 'color_cubrimiento', 'color_fondo', 'firmeza_hombros', 'mejilla_1', 'mejilla_2', 'firmeza_punta', 'firmeza_sutura', 'brix',
    'recepcion_id',

    ];



    protected $dates = ['fecha_cosecha', 'fecha_recepcion', 'fecha_inspeccion'];


    //Relaciones
    public function Exportadora()
    {
        return $this->belongsTo(Exportadora::class, 'exportadora_id');
    }


    public function Productor()
    {
        return $this->belongsTo(Productor::class, 'productor_id');
    }


    public function Campo()
    {
        return $this->belongsTo(ProductorCampo::class, 'campo_id');
    }


    public function Especie()
    {
        return $this->belongsTo(Especie::class, 'especie_id');
    }


    public function Variedad()
    {
        return $this->belongsTo(Variedad::class, 'variedad_id');
    }


    public function Recepcion()
    {
        return $this->belongsTo(CarozosRecepcion::class, 'recepcion_id');
    }




       //Query Scope
       public function scopeTemporadas($query, $RequestTemporadas)
       {
           if($RequestTemporadas)
           return $query->where('temporada', '=', $RequestTemporadas);
       }


       public function scopeExportadoras($query, $RequestExportadoras)
       {
           if($RequestExportadoras)
           return $query->where('exportadora_id', '=', $RequestExportadoras);
       }


       public function scopeProductores($query, $RequestProductores)
       {
           if($RequestProductores)
           return $query->where('productor_id', '=', $RequestProductores);
       }



       public function scopeCampos($query, $RequestCampos)
       {
           if($RequestCampos)
           return $query->where('campo_id', '=', $RequestCampos);
       }

       public function scopeCSG($query, $RequestCSG)
       {
           if($RequestCSG)
           return $query->where('csg', '=', $RequestCSG);
       }



       public function scopeVariedad($query, $RequestVariedades)
       {
           if($RequestVariedades)
           return $query->where('variedad_id', '=', $RequestVariedades);
       }



       public function scopeLotes($query, $RequestLotes)
       {
           if($RequestLotes)
           return $query->where('lote', '=', $RequestLotes);
       }


       public function scopeGuias($query, $RequestGuias)
       {
           if($RequestGuias)
           return $query->where('guia', '=', $RequestGuias);
       }



       public function scopeCodigo($query, $RequestCodigo)
       {
           if($RequestCodigo)
           return $query->where('codigo', '=', $RequestCodigo);
       }



}
