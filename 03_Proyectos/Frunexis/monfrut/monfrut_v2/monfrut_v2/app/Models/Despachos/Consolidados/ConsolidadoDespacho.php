<?php

namespace App\Models\Despachos\Consolidados;

use App\Models\Data\Recibidor;
use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use Illuminate\Database\Eloquent\Model;

class ConsolidadoDespacho extends Model
{

    protected $table = 'despachos_consolidados';


    protected $fillable = [
    //Descripción
    'fecha', 'codigo', 'nave', 'exportadora', 'recibidor', 'especie', 'puerto_salida',
    'pais_destino', 'puerto_destino', 'planta', 'contenedor',
    //Información
    'hora_inicio', 'hora_termino', 'instructivo', 'booking', 'cant_pallet',
    'temperatura_seteo', 'tipo_termografo', 'tipo_termografo_2', 'inspector',
    //Sellos
    'sellos_naviera', 'sellos_planta', 'sellos_sag_usda', 'sellos_lavado',
    //Transporte
    'despachador', 'empresa_transporte', 'patente_camimon', 'patente_carro', 'numero_guia', 'chofer',
    'rut_chofer', 'telefono_chofer',
    //Otros
    'resolucion', 'observaciones',
    //Exterior Container
    'numero_exterior_container', 'fabricacion_exterior_container', 'agujeros_exterior_container', 'sin_etiquetas_exterior_container',
    'sello_pretrip_exterior_container',
    //Interior Container
    'pre_enfriado_interior_container', 'sin_etiqueta_interior_container', 'suciedad_interior_container', 'seco_interior_container',  'plagas_interior_container',
    'olores_interior_container', 'hermetico_interior_container', 'espacios_libres_interior_container',
    //Inspeccion Carga
    'packing_list_inspeccion_carga', 'refigeracion_detenida_inspeccion_carga', 'temperaturas_inspeccion_carga', 'bufandas_inspeccion_carga',
    'identificacion_cajas_inspeccion_carga', 'estado_carga_inspeccion_carga', 'altura_inspeccion_carga', 'registro_temp_inspeccion_carga',
    //Verificacion Cargas
    'termografos_verificacion_carga', 'pallets_ordenados_inspeccion_carga', 'cierre_carga_inspeccion_carga', 'sellos_doc_inspeccion_carga',
    'etileno_inspeccion_carga', 'verifica_temperatura_seteo',

    'tipo_orden',
    ];




    protected $dates = ['fecha'];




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


    public function scopeGuia($query, $RequestGuia)
    {
        if($RequestGuia)
        return $query->where('numero_guia', '=', $RequestGuia);
    }


    public function scopeInstructivo($query, $RequestInstructivo)
    {
        if($RequestInstructivo)
        return $query->where('instructivo', '=', $RequestInstructivo);
    }










}
