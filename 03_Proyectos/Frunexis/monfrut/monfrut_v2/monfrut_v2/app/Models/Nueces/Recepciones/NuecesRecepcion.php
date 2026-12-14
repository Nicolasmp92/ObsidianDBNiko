<?php

namespace App\Models\Nueces\Recepciones;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class NuecesRecepcion extends Model
{



    protected $table = 'nueces_recepciones';

    protected $fillable = [
    'temporada', 'codigo', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
    'variedad_id', 'variedad', 'fecha_inicio_secador', 'fecha_termino_secador', 'fecha_inspeccion', 'lote_seco', 'numero_secador',
    'planta', 'estado_email', 'estado',  'inspector', 'url',
    ];


    protected $dates = ['fecha_inicio_secador', 'fecha_termino_secador', 'fecha_inspeccion'];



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

    public function scopeLoteSeco($query, $RequestLoteSeco)
    {
        if($RequestLoteSeco)
        return $query->where('lote_seco', '=', $RequestLoteSeco);
    }

    public function scopeNumeroSecador($query, $RequestNSecador)
    {
        if($RequestNSecador)
        return $query->where('numero_secador', '=', $RequestNSecador);
    }






}
