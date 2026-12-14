<?php

namespace App\Exports\Dagen\Consolidados;

use App\Models\Dagen\Procesos\DagenProcesoDescarte;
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
        return DagenProcesoDescarte::whereBetween('fecha_proceso', [$this->fromDate, $this->toDate])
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
            'Color Fondo Verde (%)',
            'Cuerudo Severo (%)',
            'Falta de Cubrimiento (%)',
            'Deformes (%)',
            'Frutos Dobles (%)',
            'Manchas (%)',
            'Roce (%)',
            'Golpe de Sol (%)',
            'Russet (%)',
            'Heridas Cicatrizadas (%)',
            'Bajo Calibre (%)',
            'Sobre Calibre (%)',
            'Cajas Bajo Peso (%)',
            'Otros Calidad (%)',
            'Sum. Calidad (%)',

            //Condición-->
            'Ausencia Pedúnculo (%)',
            'Fruto Deshidratado (%)',
            'Desgarro Peduncular (%)',
            'Fruta Blanda (%)',
            'Sobremadurez (%)',
            'Goma Externa (%)',
            'Grieta de Crecimiento (%)',
            'Herida Abierta (%)',
            'Machucones (%)',
            'Partiduras (%)',
            'Sutura Abierta (%)',
            'Pudriciones (%)',
            'Residuos Químicos (%)',
            'Daño Insectos (%)',
            'Hombros Blandos (%)',
            'Quemado de Sol (%)',
            'Otros Condición (%)',
            'Sum. Condición (%)',


            //Otros-->
            'Total Muestra (%)',
            'Observaciones',

        ];

    }




    /**
    * @var DagenProcesoDescarte $item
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
             $item->fondo_verde_porcent,
             $item->cuerudo_severo_porcent,
             $item->falta_cubrimiento_porcent,
             $item->deformes_porcent,
             $item->dobles_porcent,
             $item->manchas_porcent,
             $item->roce_porcent,
             $item->golpe_sol_porcent,
             $item->russet_porcent,
             $item->heridas_cicatrizadas_porcent,
             $item->bajo_calibre_porcent,
             $item->sobre_calibre_porcent,
             $item->cajas_bajo_peso_porcent,
             $item->otros_calidad_porcent,
             $item->sum_calidad_porcent,

            //Condición-->
            $item->ausencia_pedunculo_porcent,
            $item->deshidratacion_porcent,
            $item->desgarro_peduncular_porcent,
            $item->fruta_blanda_porcent,
            $item->sobremadurez_porcent,
            $item->goma_externa_porcent,
            $item->grieta_crecimiento_porcent,
            $item->herida_abierta_porcent,
            $item->machucones_porcent,
            $item->partidura_porcent,
            $item->sutura_abierta_porcent,
            $item->pudriciones_porcent,
            $item->residuos_quimicos_porcent,
            $item->dano_insectos_porcent,
            $item->hombros_blandos_porcent,
            $item->quemado_sol_porcent,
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
