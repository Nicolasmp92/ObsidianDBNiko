<?php

namespace App\Models\PreSif;

use App\Models\Cerezas\Recepciones\CerezasRecepcion;
use Illuminate\Database\Eloquent\Model;

class CerezasPreSifDetalle extends Model
{


    protected $table = 'cerezas_pre_sif_detalles';


    protected $fillable = [
    'fecha_proceso', 'turno', 'proceso', 'hora', 'lote', 'exportable', 'totes', 'nota_segregacion',
    'exportador', 'productor', 'csg', 'variedad',
    //Colores
    'falta_color', 'rojo_claro', 'rojo', 'rojo_caoba', 'caoba', 'regina', 'caoba_oscuro', 'negro',
    //Calibre
    'precalibre', 'cal_l', 'cal_xl', 'cal_j', 'cal_2j', 'cal_3j', 'cal_4j', 'cal_5j',
    //Defectos
    'frutos_blandos', 'machucones', 'dano_pajaros', 'partiduras', 'pudriciones',
    'recepcion_id', 'presif_id',
    ];



    protected $dates = ['fecha_proceso'];



    //Relaciones
    public function PreSif()
    {
        return $this->belongsTo(CerezasPreSif::class, 'presif_id');
    }


    public function Recepcion()
    {
        return $this->belongsTo(CerezasRecepcion::class, 'recepcion_id');
    }






}
