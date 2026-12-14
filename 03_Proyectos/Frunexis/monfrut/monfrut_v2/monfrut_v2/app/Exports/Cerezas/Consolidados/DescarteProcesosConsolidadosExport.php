<?php

namespace App\Exports\Cerezas\Consolidados;

use App\Models\Cerezas\Procesos\CerezasProcesoDescarte;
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
    private $RequestProductores         = null;
    private $RequestCsg                 = null;
    private $RequestVariedades          = null;
    private $RequestProcesos            = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCsg                  = $RequestCsg;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestProcesos             = $RequestProcesos;
        $this->RequestCodigo               = $RequestCodigo;

    }





    public function collection()
    {


        //Cerezas Proceso Descarte
        return CerezasProcesoDescarte::whereBetween('fecha_proceso', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->RequestExportadoras)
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
            'Manchas (%)',
            'Frutos Dobles (%)',
            'Heridas Cicatrizadas (%)',
            'Russet (%)',
            'Ausencia Pedicelo (%)',
            'Golpe de Sol (%)',
            'Deformes (%)',
            'Sutura Completa (%)',
            'Falta de Color (%)',
            'Bajo Calibre (%)',
            'Sobre Calibre (%)',
            'Resto Floral (%)',
            'Otros Calidad (%)',
            'Sum. Calidad (%)',

            //Condición-->
            'Deshi. Pedicelo (%)',
            'Deshi. Pedicelo Severa (%)',
            'Frutos Blandos (%)',
            'Machucones (%)',
            'Part. Longitudinal (%)',
            'Part. Media Luna (%)',
            'Part. Apical (%)',
            'Pitting (%)',
            'Deshi. Frutos (%)',
            'Pudriciones (%)',
            'Heridas Abiertas (%)',
            'Daño por Pájaros (%)',
            'Daño Insectos (%)',
            'Residuos (%)',
            'Presencia Insectos (%)',
            'Otros Condición (%)',
            'Sum. Condición (%)',


            //Otros-->
            'Total Muestra (%)',
            'Observaciones',

        ];

    }




    /**
    * @var CerezasProcesoDescarte $item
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
            $item->manchas_porcent,
            $item->dobles_porcent,
            $item->cicatrizadas_porcent,
            $item->russet_porcent,
            $item->ausencia_pedicelo_porcent,
            $item->golpe_sol_porcent,
            $item->deformes_porcent,
            $item->sutura_completa_porcent,
            $item->falta_color_porcent,
            $item->precalibre_porcent,
            $item->sobre_calibre_porcent,
            $item->resto_floral_porcent,
            $item->otros_calidad_porcent,
            $item->sum_calidad_porcent,

            //Condición-->
            $item->deshidratacion_pedicelo_porcent,
            $item->deshidratacion_pedicelo_severa_porcent,
            $item->blandos_porcent,
            $item->machucones_porcent,
            $item->partiduras_longitudinal_porcent,
            $item->partidura_media_luna_porcent,
            $item->partidura_apical_porcent,
            $item->pitting_porcent,
            $item->deshidratacion_porcent,
            $item->pudriciones_porcent,
            $item->heridas_porcent,
            $item->dano_pajaros_porcent,
            $item->dano_insectos_porcent,
            $item->residuos_porcent,
            $item->presencia_insectos_porcent,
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
