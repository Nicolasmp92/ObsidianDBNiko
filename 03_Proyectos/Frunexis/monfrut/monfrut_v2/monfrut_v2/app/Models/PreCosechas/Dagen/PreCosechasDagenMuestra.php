<?php

namespace App\Models\PreCosechas\Dagen;


use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;




class PreCosechasDagenMuestra extends Model
{


    protected $table = 'precosechas_dagen_muestras';

    protected $fillable = [
        //INFO
        'temporada', 'codigo', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
        'variedad_id', 'variedad', 'fecha',

        //MUESTRA
        'numero', 'fecha_precosecha', 'nombre_muestra',

        'muestra_calibres', 'cal_precalibre', 'cal_precalibre_porcent', 'cal_xl', 'cal_xl_porcent', 'cal_j', 'cal_j_porcent', 'cal_2j', 'cal_2j_porcent',
        'cal_3j', 'cal_3j_porcent', 'cal_4j', 'cal_4j_porcent',

        'muestra_colores', 'color_menos_30', 'color_menos_30_porcent', 'color_30_50', 'color_30_50_porcent', 'color_50_70', 'color_50_70_porcent',
        'color_mayor_70', 'color_mayor_70_porcent',

        'precosecha_id',


    ];


    protected $dates = ['fecha', 'fecha_precosecha'];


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

    public function PreCosecha()
    {
        return $this->belongsTo(PreCosechasDagen::class, 'precosecha_id');
    }




     //Query Scope
      public function scopeTemporadas($query, $RequestTemporadas)
      {
          if($RequestTemporadas)
          return $query->where('temporada', '=', $RequestTemporadas);
      }

      public function scopeExportadora($query, $RequestExportadoras)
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


      public function scopeEspecie($query, $RequestEspecies)
      {
          if($RequestEspecies)
          return $query->where('especie_id', '=', $RequestEspecies);
      }


      public function scopeVariedad($query, $RequestVariedades)
      {
          if($RequestVariedades)
          return $query->where('variedad_id', '=', $RequestVariedades);
      }


      public function scopeCodigo($query, $RequestCodigo)
      {
          if($RequestCodigo)
          return $query->where('codigo', '=', $RequestCodigo);
      }



}
