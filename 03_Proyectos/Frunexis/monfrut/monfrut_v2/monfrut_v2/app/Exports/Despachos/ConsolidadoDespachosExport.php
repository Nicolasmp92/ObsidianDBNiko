<?php

namespace App\Exports\Despachos;

use App\Models\Despachos\Consolidados\ConsolidadoDespacho;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class ConsolidadoDespachosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $fromDate                   = null;
    private $toDate                     = null;
    private $temporadaName              = null;

    private $RequestNaves               = null;
    private $RequestExportadoras        = null;
    private $RequestRecibidores         = null;
    private $RequestBooking             = null;
    private $RequestContenedor          = null;
    private $especie                    = null;
    private $planta                     = null;



    public function __construct($fromDate, $toDate, $temporadaName, $RequestNaves, $RequestExportadoras, $RequestRecibidores, $RequestBooking, $RequestContenedor, $especie, $planta)
    {
        $this->fromDate                 = $fromDate;
        $this->toDate                   = $toDate;
        $this->temporadaName            = $temporadaName;

        $this->RequestNaves             = $RequestNaves;
        $this->RequestExportadoras      = $RequestExportadoras;
        $this->RequestRecibidores       = $RequestRecibidores;
        $this->RequestBooking           = $RequestBooking;
        $this->RequestContenedor        = $RequestContenedor;
        $this->especie                  = $especie;
        $this->planta                   = $planta;

    }






    public function collection()
    {

        return  ConsolidadoDespacho::whereBetween('fecha', [$this->fromDate, $this->toDate])
                    ->where('planta', $this->planta)
                    ->where('especie', $this->especie)
                    ->Naves($this->RequestNaves)
                    ->Exportadoras($this->RequestExportadoras)
                    ->Recibidores($this->RequestRecibidores)
                    ->Booking($this->RequestBooking)
                    ->Contenedor($this->RequestContenedor)
                    ->orderBy('id', 'Desc')
                    ->get();


    }




    public function headings(): array
    {
        return [
            'Fecha',
            'Código',
            'Nave',
            'Exportadora',
            'Recibidor',
            'Especie',
            'Puerto Salida',
            'País Destino',
            'Puerto Destino',
            'Planta',
            'N° Contenedor',
            'Hora Inicio',
            'Hora Término',
            'Instructivo',
            'Booking',
            'Cant. Pallet',
            'T° Seteo',
            'Termógrafo 1',
            'Termógrafo 2',
            'Inspector',
            'Sello Naviera',
            'Sello Planta',
            'Sello SAG',
            'Sello Lavado',
            'Despachador',
            'Empresa Transporte',
            'Patente Camión',
            'Patente Carro',
            'N° Guía',
            'Chofer',
            'Rut Chofer',
            'Fono Chofer',
            'Resolución',
            'Observaciones',

            'N° Container',
            'Fabricacion',
            'Agujeros',
            'Sin Etiquetas',
            'Sello Pretrip',
            'Pre Enfriado',
            'Sin Etiqueta',
            'Suciedad',
            'Seco',
            'Plagas',
            'Olores',
            'Hermetico',
            'Espacios',
            'Packing List',
            'Refigeracion Detenida',
            'T°',
            'Bufandas',
            'Identificacion Cajas',
            'Estado Carga',
            'Altura',
            'Registro T°',
            'Termografos',
            'Pallets Ordenados',
            'Cierre Carga',
            'Sellos Doc.',
            'Etileno',
            'Verifica T° Seteo',

        ];

    }




    /**
    * @var ConsolidadoDespacho $item
    */





    public function map($item): array
    {


        return [
            $item->fecha->format('d-m-Y'),
            $item->codigo,
            $item->nave,
            $item->exportadora,
            $item->recibidor,
            $item->especie,
            $item->puerto_salida,
            $item->pais_destino,
            $item->puerto_destino,
            $item->planta,
            $item->contenedor,
            $item->hora_inicio,
            $item->hora_termino,
            $item->instructivo,
            $item->booking,
            $item->cant_pallet,
            $item->temperatura_seteo,
            $item->tipo_termografo,
            $item->tipo_termografo_2,
            $item->inspector,
            $item->sellos_naviera,
            $item->sellos_planta,
            $item->sellos_sag_usda,
            $item->sellos_lavado,
            $item->despachador,
            $item->empresa_transporte,
            $item->patente_camimon,
            $item->patente_carro,
            $item->numero_guia,
            $item->chofer,
            $item->rut_chofer,
            $item->telefono_chofer,
            $item->resolucion,
            $item->observaciones,
            $item->numero_exterior_container,
            $item->fabricacion_exterior_container,
            $item->agujeros_exterior_container,
            $item->sin_etiquetas_exterior_container,
            $item->sello_pretrip_exterior_container,
            $item->pre_enfriado_interior_container,
            $item->sin_etiqueta_interior_container,
            $item->suciedad_interior_container,
            $item->seco_interior_container,
            $item->plagas_interior_container,
            $item->olores_interior_container,
            $item->hermetico_interior_container,
            $item->espacios_libres_interior_container,
            $item->packing_list_inspeccion_carga,
            $item->refigeracion_detenida_inspeccion_carga,
            $item->temperaturas_inspeccion_carga,
            $item->bufandas_inspeccion_carga,
            $item->identificacion_cajas_inspeccion_carga,
            $item->estado_carga_inspeccion_carga,
            $item->altura_inspeccion_carga,
            $item->registro_temp_inspeccion_carga,
            $item->termografos_verificacion_carga,
            $item->pallets_ordenados_inspeccion_carga,
            $item->cierre_carga_inspeccion_carga,
            $item->sellos_doc_inspeccion_carga,
            $item->etileno_inspeccion_carga,
            $item->verifica_temperatura_seteo,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }


















}
