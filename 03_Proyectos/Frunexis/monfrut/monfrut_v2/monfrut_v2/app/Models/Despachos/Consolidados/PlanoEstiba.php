<?php

namespace App\Models\Despachos\Consolidados;

use Illuminate\Database\Eloquent\Model;

class PlanoEstiba extends Model
{
    protected $table = 'despachos_consolidados_plano_estibas';


    protected $fillable = [

    //Descripción
    'fecha', 'codigo', 'nave', 'exportadora', 'recibidor', 'especie', 'puerto_salida',
    'pais_destino', 'puerto_destino', 'planta', 'contenedor', //10

    //Información
    'instructivo', 'booking', 'temperatura_seteo', 'inspector', //3

    //Sellos
    'sellos_naviera', 'sellos_planta', 'sellos_sag_usda', 'sellos_lavado', //4



    'numero_pallet', 'cajas', 'temperatura_1', 'temperatura_2', 'sentido', 'cumple', 'termografo', 'orientacion', 'numero_orden',
    'consolidado_id'
    ];

    protected $dates = ['fecha'];



    public function Consolidado()
    {

        return $this->belongsTo(ConsolidadoDespacho::class, 'consolidado_id');

    }






        //Query Scope
        public function scopeNavieras($query, $RequestNavieras)
        {
            if($RequestNavieras)
            return $query->where('naviera', '=', $RequestNavieras);
        }


        public function scopeNaves($query, $RequestNaves)
        {
            if($RequestNaves)
            return $query->where('nave', '=', $RequestNaves);
        }

        public function scopeExportadoras($query, $RequestExportadoras)
        {
            if($RequestExportadoras)
            return $query->where('exportadora', '=', $RequestExportadoras);
        }


        public function scopeRecibidores($query, $recibidores)
        {
            if($recibidores)
            return $query->where('recibidor', '=', $recibidores);
        }


        public function scopeBooking($query, $RequestBooking)
        {
            if($RequestBooking)
            return $query->where('booking', '=', $RequestBooking);
        }


        public function scopeContenedor($query, $RequestContenedor)
        {
            if($RequestContenedor)
            return $query->where('contenedor', '=', $RequestContenedor);
        }







}
