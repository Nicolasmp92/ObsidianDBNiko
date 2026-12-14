<?php

namespace App\Exports\Nueces\Consolidados;

use App\Models\Nueces\Ensacado\NuecesEnsacadoMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class ProcesosConsolidadosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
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


        //Procesos
        return NuecesEnsacadoMuestra::whereBetween('fecha_proceso', [$this->fromDate, $this->toDate])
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
            'Nota Muestra (%)',
            'Código',
            'Exportadora',
            'Productor',
            'Campo',
            'CSG',
            'Temporada',
            'Especie',
            'Variedad',
            'Fecha Proceso',
            'Planta',
            'Fecha Inspección',
            'Lote',
            'Hora',
            'Calibre',
            'N° Frutos',
            'Nota Apertura',
            'Nota Embalaje',
            'Etiqueta',
            'N° Salida',
            'Peso (Gr)',

            //Defectos-->
            'Casco Abierto (%)',
            'Nuez Quebrada (%)',
            'Nuez Trizada (%)',
            'Nuez Partida (%)',
            'Mancha Leve (%)',
            'Mancha Severa (%)',
            'Pelón Adherido (%)',
            'Cáscara Imperfecta (%)',
            'Manchas Humedad (%)',
            'Hongos (%)',
            'Mancha Dorada Leve (%)',
            'Mancha Dorada Severa (%)',
            'Sobre Calibre (%)',
            'Bajo Calibre (%)',
            'Otros Defectos (%)',
            'Sum. Defectos (%)',
            'Observaciones',

        ];

    }




    /**
    * @var NuecesEnsacadoMuestra $item
    */





    public function map($item): array
    {


        return [
            $item->proceso,
            $item->nota_muestra,

            $item->codigo,
            $item->exportadora,
            $item->productor,
            $item->campo,
            $item->csg,
            $item->temporada,
            $item->especie,
            $item->variedad,
            $item->fecha_proceso->format('d-m-Y'),
            $item->planta,
            $item->fecha_proceso->format('d-m-Y'),
            $item->lote,
            $item->hora,
            $item->calibre,
            $item->numero_frutos,
            $item->nota_apertura,
            $item->nota_embalaje,
            $item->etiqueta,
            $item->numero_salida,
            $item->peso_neto,

            //Defectos-->
            $item->casco_abierto_porcent,
            $item->nuez_quebrada_porcent,
            $item->nuez_trizada_porcent,
            $item->nuez_partida_porcent,
            $item->mancha_leve_porcent,
            $item->mancha_severa_porcent,
            $item->pelon_adherido_porcent,
            $item->cascara_imperfecta_porcent,
            $item->manchas_humedad_porcent,
            $item->hongos_porcent,
            $item->mancha_dorada_leve_porcent,
            $item->mancha_dorada_severa_porcent,
            $item->sobre_calibre_porcent,
            $item->bajo_calibre_porcent,
            $item->otros_defectos_porcent,
            $item->sum_defectos,
            $item->observaciones,

        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }







}
