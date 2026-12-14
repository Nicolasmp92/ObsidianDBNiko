<?php

namespace App\Exports\Nueces\Consolidados;

use App\Models\Nueces\Ensacado\NuecesEnsacadoAnalisisSemilla;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class AnalisisSemillaConsolidadosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


        private $fromDate                   = null;
        private $toDate                     = null;
        private $RequestExportadoras        = null;
        private $RequestProductores         = null;
        private $RequestCSG                 = null;
        private $RequestVariedades          = null;
        private $RequestProcesos            = null;
        private $RequestCodigo              = null;



        public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestProcesos, $RequestCodigo)
        {
            $this->fromDate                    = $fromDate;
            $this->toDate                      = $toDate;
            $this->RequestExportadoras         = $RequestExportadoras;
            $this->RequestProductores          = $RequestProductores;
            $this->RequestCSG                  = $RequestCSG;
            $this->RequestVariedades           = $RequestVariedades;
            $this->RequestProcesos             = $RequestProcesos;
            $this->RequestCodigo               = $RequestCodigo;

        }



        public function collection()
        {


            //Data
            return NuecesEnsacadoAnalisisSemilla::whereBetween('fecha_proceso', [$this->fromDate, $this->toDate])
                ->Exportadoras($this->RequestExportadoras)
                ->Productores($this->RequestProductores)
                ->CSG($this->RequestCSG)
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
                'CSG',
                'Temporada',
                'Especie',
                'Variedad',
                'Fecha Proceso',
                'Planta',

                'Hora',
                'Peso Muestra (Gr)',
                'N° Frutos',
                'Lote',
                'Salida',
                'Cáscara (%)',
                'Semilla (%)',
                'Merma (%)',
                'Total (%)',

                //Defectos-->
                'Daño Insectos (%)',
                'Hongo Activo (%)',
                'Hongo Inactivo (%)',
                'Resecas Leves (%)',
                'Resecas Graves (%)',
                'Vanas (%)',
                'Manchas Leves (%)',
                'Manchas Graves (%)',
                'Mancha Naranja (%)',
                'Rancidez (%)',
                'Membrana Adherida (%)',
                'Total Defectos (%)',

                //Colores-->
                'Extra Light (%)',
                'Light (%)',
                'Light Ámbar (%)',
                'Ámbar (%)',
                'Amarillas (%)',
                'Total Color (%)',
                'Observaciones',

            ];

        }




        /**
        * @var NuecesEnsacadoAnalisisSemilla $item
        */





        public function map($item): array
        {


            return [
                $item->proceso,
                $item->codigo,
                $item->exportadora,
                $item->productor,
                $item->csg,
                $item->temporada,
                $item->especie,
                $item->variedad,
                $item->fecha_proceso->format('d-m-Y'),
                $item->planta,

                $item->hora,
                $item->peso_muestra,
                $item->numero_frutos,
                $item->lote,
                $item->numero_salida,
                $item->peso_cascara_porcent,
                $item->peso_semilla_porcent,
                $item->peso_merma_porcent,
                $item->peso_total_porcent,

                //Defectos-->
                $item->dano_insectos_porcent,
                $item->hongo_activo_porcent,
                $item->hongo_inactivo_porcent,
                $item->resecas_leves_porcent,
                $item->resecas_graves_porcent,
                $item->vanas_porcent,
                $item->manchas_leves_semilla_porcent,
                $item->manchas_graves_porcent,
                $item->mancha_naranja_porcent,
                $item->rancidez_porcent,
                $item->membrana_adherida_porcent,
                $item->total_defectos_porcent,

                //Colores-->
                $item->extra_light_porcent,
                $item->light_porcent,
                $item->light_ambar_porcent,
                $item->ambar_porcent,
                $item->amarillas_porcent,
                $item->total_colores_porcent,
                $item->observaciones,

            ];


        }



        public function chunkSize(): int
        {
            return 1000;
        }


















}
