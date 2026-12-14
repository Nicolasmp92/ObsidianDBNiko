<?php

namespace App\Models\Cerezas\Recepciones;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;



class CerezasRecepcionCalibre extends Model
{

    protected $table = 'cerezas_recepciones_calibres';


    protected $fillable = [
    //Informacion
    'temporada', 'codigo', 'exportadora_id', 'exportadora', 'productor_id', 'productor', 'campo_id', 'campo', 'csg', 'especie_id', 'especie',
    'variedad_id', 'variedad', 'fecha_cosecha', 'fecha_recepcion', 'fecha_inspeccion', 'lote', 'guia', 'bins', 'totes', 'sdp', 'planta', 'segregacion',

    //Calibres
    'numero', 'numero_orden', 'calibre', 'calibre_id', 'serie', 'color', 'rango_min', 'rango_max', 'tipo_medicion',
    'peso_frutos', 'porcentaje', 'recepcion_id',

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
        return $this->belongsTo(CerezasRecepcion::class, 'recepcion_id');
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



    public function scopeLote($query, $RequestLote)
    {
        if($RequestLote)
        return $query->where('lote', '=', $RequestLote);
    }


    public function scopeGuia($query, $RequestGuia)
    {
        if($RequestGuia)
        return $query->where('guia', '=', $RequestGuia);
    }

    public function scopeCodigo($query, $RequestCodigo)
    {
        if($RequestCodigo)
        return $query->where('codigo', '=', $RequestCodigo);
    }

    public function scopeSegregacion($query, $RequestSegregacion)
    {
        if($RequestSegregacion)
        return $query->where('segregacion', '=', $RequestSegregacion);
    }





}
