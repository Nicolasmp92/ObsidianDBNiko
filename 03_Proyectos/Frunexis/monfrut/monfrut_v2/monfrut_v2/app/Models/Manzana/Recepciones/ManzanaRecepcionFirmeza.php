<?php

namespace App\Models\Manzana\Recepciones;

use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use Illuminate\Database\Eloquent\Model;

class ManzanaRecepcionFirmeza extends Model
{



    protected $table = 'manzana_recepciones_firmezas';


    protected $fillable = [
    //Informacion
    'temporada', 'codigo', 'exportadora_id', 'exportadora_nombre', 'productor_id', 'productor_nombre', 'campo_id', 'campo', 'csg', 'especie_id', 'especie_nombre',
    'variedad_id', 'variedad_nombre', 'fecha_recepcion',
    'planta_id', 'lote', 'guia', 'segregacion', 'numero',
    //Calibre
    'numero_muestra', 'almidon', 'firmeza_1', 'firmeza_2', 'brix',
    'recepcion_id',
    ];



    protected $dates = ['fecha_recepcion'];




    //Relaciones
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
        return $this->belongsTo(ManzanaRecepcion::class, 'recepcion_id');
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



    public function scopeLote($query, $RequestLotes)
    {
        if($RequestLotes)
        return $query->where('lote', '=', $RequestLotes);
    }


    public function scopeGuia($query, $RequestGuias)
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
