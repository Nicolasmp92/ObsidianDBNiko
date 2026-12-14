<?php

namespace App\Exports\Peras\Consolidados;

use App\Models\Peras\Procesos\PerasProcesoDescarte;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class DescarteProcesosConsolidadosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestExportadoras        = null;
    private $RequestEspecies            = null;
    private $RequestProductores         = null;
    private $RequestCsg                 = null;
    private $RequestVariedades          = null;
    private $RequestProcesos            = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestEspecies             = $RequestEspecies;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCsg                  = $RequestCsg;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestProcesos             = $RequestProcesos;
        $this->RequestCodigo               = $RequestCodigo;

    }



    public function collection()
    {


        //descartes
        return PerasProcesoDescarte::whereBetween('fecha_proceso', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->RequestExportadoras)
            ->where('especie_id', $this->RequestEspecies)
            ->Exportadoras($this->RequestExportadoras)
            ->Productores($this->RequestProductores)
            ->Csg($this->RequestCsg)
            ->Variedad($this->RequestVariedades)
            ->Proceso($this->RequestProcesos)
            ->Codigo($this->RequestCodigo)
            ->orderBy('id', 'Desc')
            ->get();



    }



    public function headings(): array
    {
        return [
            'N° Proceso',
            'Código',
            'Exportadora',
            'Productor',
            'Temporada',
            'Especie',
            'Variedad',
            'Fecha Proceso',
            'Planta',

            '% Exportable',
            'N° frutos',
            'N° Proceso',
            'N° Lote',
            'Hora',
            'Tipo Descarte',


            //Calidad-->
            'Bajo Calibre (%)',
            'Sobre Calibre (%)',
            'Fondo Amarillo (%)',
            'Falta Cubrimiento (%)',
            'Manchas (%)',
            'Roce (%)',
            'Russet (%)',
            'Coloración Severa (%)',
            'Descalibre (%)',
            'Golpe de Sol (%)',
            'Ramaleo (%)',
            'Deformes (%)',
            'H. Cicatrizada (%)',
            'Litiasis (%)',
            'Cuello Curvo Severo (%)',
            'Daño Heladas (%)',
            'Daño Granizo (%)',
            'Pedúnculo Cortado (%)',
            'Sin Pedúnculo (%)',
            'Presc. Insectos (%)',
            'Venturia (%)',
            'Otros Calidad (%)',
            'Sum. Calidad (%)',

            //Condición-->
            'Chanchito Blanco (%)',
            'Daño Polillas (%)',
            'Desgarro Peduncular (%)',
            'Deshidratación (%)',
            'Escamas (%)',
            'Grieta Crecimiento (%)',
            'Herida Peduncular (%)',
            'Heridas Abiertas (%)',
            'Machucones (%)',
            'Partiduras (%)',
            'Pudriciones (%)',
            'Quemado de Sol (%)',
            'Residuos Químicos (%)',
            'Sobremadurez (%)',
            'Frutos Blandos (%)',
            'Sobremadurez Interna (%)',
            'Daño Mecánico (%)',
            'Daño Químico (%)',
            'Otros Condición (%)',
            'Sum. Condición (%)',


            //Otros-->
            'Total Muestra (%)',
            'Observaciones',

        ];

    }




    /**
    * @var PerasProcesoDescarte $item
    */





    public function map($item): array
    {

        return [
            $item->proceso,
            $item->codigo,
            $item->exportadora,
            $item->productor,
            $item->temporada,
            $item->especie,
            $item->variedad,
            $item->fecha_proceso->format('d-m-Y'),
            $item->planta,

            $item->exportable_porcent,
            $item->numero_frutos,
            $item->Proceso->proceso,
            $item->lote,
            $item->hora,
            $item->tipo_descarte,


             //Calidad-->
             $item->bajo_calibre_porcent,
             $item->sobre_calibre_porcent,
             $item->fondo_amarillo_porcent,
             $item->falta_cubrimiento_porcent,
             $item->manchas_porcent,
             $item->roce_porcent,
             $item->russet_porcent,
             $item->coloracion_severa_porcent,
             $item->descalibre_porcent,
             $item->golpe_sol_porcent,
             $item->ramaleo_porcent,
             $item->deformes_porcent,
             $item->herida_cicatrizada_porcent,
             $item->litiasis_porcent,
             $item->cuello_curvo_severo_porcent,
             $item->dano_heladas_porcent,
             $item->dano_granizo_porcent,
             $item->pedunculo_cortado_porcent,
             $item->sin_pedunculo_porcent,
             $item->presencia_insecto_porcent,
             $item->venturia_porcent,
             $item->otros_calidad_porcent,
             $item->sum_calidad_porcent,

             //Condición-->
             $item->chanchito_blanco_porcent,
             $item->dano_polilla_porcent,
             $item->desgarro_peduncular_porcent,
             $item->deshidratacion_porcent,
             $item->escamas_porcent,
             $item->grieta_crecimiento_porcent,
             $item->herida_peduncular_porcent,
             $item->heridas_porcent,
             $item->machucones_porcent,
             $item->partiduras_porcent,
             $item->pudriciones_porcent,
             $item->quemado_sol_porcent,
             $item->residuos_quimicos_porcent,
             $item->sobremadurez_porcent,
             $item->frutos_blandos_porcent,
             $item->sobremadurez_interno_porcent,
             $item->dano_mecanico_porcent,
             $item->dano_quimico_porcent,
             $item->otros_condicion_porcent,
             $item->sum_condicion_porcent,

            //Otros-->
            $item->total_muestra,
            $item->observaciones,

        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }





}
