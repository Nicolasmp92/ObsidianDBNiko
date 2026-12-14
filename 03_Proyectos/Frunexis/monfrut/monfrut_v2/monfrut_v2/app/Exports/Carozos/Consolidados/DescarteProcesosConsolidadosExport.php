<?php

namespace App\Exports\Carozos\Consolidados;

use App\Models\Carozos\Procesos\CarozosProcesoDescarte;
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
        return CarozosProcesoDescarte::whereBetween('fecha_proceso', [$this->fromDate, $this->toDate])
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
            'Falta C. Cubrimiento (%)',
            'Heridas Cicatrizadas (%)',
            'Russet (%)',
            'Manchas-Roce (%)',
            'Golpe de Sol (%)',
            'Deformes (%)',
            'Inking (%)',
            'Virosis (%)',
            'Bajo Calibre (%)',
            'Sobre Calibre (%)',
            'Gomosis (%)',
            'Ramaleo (%)',
            'Otros Calidad (%)',
            'Sum. Calidad (%)',

            //Condición-->
            'Carozo Partido (%)',
            'Deshidratación Fruto (%)',
            'Desgarro Peduncular (%)',
            'Fruta Elástica (%)',
            'Grieta de Crecimiento (%)',
            'Sutura Abierta (%)',
            'Sobremaduros o Blandos (%)',
            'Machucones (%)',
            'Punta Blanda (%)',
            'Heridas Abiertas (%)',
            'Daño por Insectos (%)',
            'Pudriciones (%)',
            'Residuos Químicos (%)',
            'Presencia de Insectos (%)',
            'Daño Mecánico (%)',
            'Otros Condición (%)',
            'Sum. Condición (%)',


            //Otros-->
            'Total Muestra (%)',
            'Observaciones',

        ];

    }




    /**
    * @var CarozosProcesoDescarte $item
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
            $item->falta_cubrimiento_porcent,
            $item->heridas_cicatrizadas_porcent,
            $item->russet_porcent,
            $item->manchas_roce_porcent,
            $item->golpe_sol_porcent,
            $item->deformes_porcent,
            $item->inking_porcent,
            $item->virosis_porcent,
            $item->bajo_calibre_porcent,
            $item->gomosis_porcent,
            $item->ramaleo_porcent,
            $item->otros_calidad_porcent,
            $item->sum_calidad_porcent,

            //Condición-->
            $item->carozo_partido_porcent,
            $item->deshidratacion_porcent,
            $item->desgarro_peduncular_porcent,
            $item->fruta_elastica_porcent,
            $item->grieta_crecimiento_porcent,
            $item->sutura_abierta_porcent,
            $item->fruta_blanda_porcent,
            $item->machucones_porcent,
            $item->punta_blanda_porcent,
            $item->heridas_porcent,
            $item->dano_insectos_porcent,
            $item->pudricion_porcent,
            $item->residuos_quimicos_porcent,
            $item->presencia_insectos_porcent,
            $item->dano_mecanico_porcent,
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
