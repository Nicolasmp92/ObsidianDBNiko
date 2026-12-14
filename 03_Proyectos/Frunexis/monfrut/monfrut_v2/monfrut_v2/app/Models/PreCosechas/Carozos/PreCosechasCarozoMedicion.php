<?php

namespace App\Models\PreCosechas\Carozos;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;




class PreCosechasCarozoMedicion extends Model
{


    protected $table = 'precosechas_carozos_mediciones';

    protected $fillable = [

        //INFO
        'temporada', 'codigo', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
        'variedad_id', 'variedad', 'fecha',

        //MUESTRA
        'numero', 'fecha_precosecha', 'nombre_muestra',

        //MEDICIONES
        'numero_muestra', 'peso', 'calibre', 'color_fondo', 'cubrimiento', 'presion_hombro', 'm_1', 'm_2',
        'presion_punta', 'presion_quilla', 'sol_sol', 'diametro', 'observaciones',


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
          return $this->belongsTo(PreCosechasCarozo::class, 'precosecha_id');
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
