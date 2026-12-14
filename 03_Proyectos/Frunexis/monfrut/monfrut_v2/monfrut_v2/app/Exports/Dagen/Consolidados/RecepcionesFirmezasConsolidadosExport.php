<?php

namespace App\Exports\Dagen\Consolidados;

use App\Models\Dagen\Recepciones\DagenRecepcionFirmeza;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class RecepcionesFirmezasConsolidadosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */



    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestExportadoras        = null;
    private $RequestLotes               = null;
    private $RequestGuias               = null;
    private $RequestProductores         = null;
    private $RequestCSG                 = null;
    private $RequestVariedades          = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestLotes, $RequestGuias, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestLotes                = $RequestLotes;
        $this->RequestGuias                = $RequestGuias;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCSG                  = $RequestCSG;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestCodigo               = $RequestCodigo;


    }




    public function collection()
    {


        return DagenRecepcionFirmeza::whereBetween('fecha_recepcion', [$this->fromDate, $this->toDate])
             ->where('exportadora_id', $this->RequestExportadoras)
             ->Lotes($this->RequestLotes)
             ->Guias($this->RequestGuias)
             ->Productores($this->RequestProductores)
             ->CSG($this->RequestCSG)
             ->Variedad($this->RequestVariedades)
             ->Codigo($this->RequestCodigo)
             ->orderBy('id', 'Desc')
             ->get();



    }




    public function headings(): array
    {
        return [
            'Temporada',
            'Tipo',
            'Exportadora',
            'Productor',
            'Campo',
            'CSG',
            'Especie',
            'Variedad',
            'Fecha Cosecha',
            'Fecha Recepción',
            'Fecha Inspección',
            'Lote',
            'Guía',
            'SDP',
            'Planta',

            'Color Cubrimiento',
            'PSI Mejilla',
            'Brix',

        ];

    }




    /**
    * @var DagenRecepcionFirmeza $item
    */





    public function map($item): array
    {

        return [
            $item->temporada,
            'FIRMEZAS',
            $item->exportadora,
            $item->productor,
            $item->campo,
            $item->csg,
            $item->especie,
            $item->variedad,
            $item->fecha_cosecha->format('d-m-Y'),
            $item->fecha_recepcion->format('d-m-Y'),
            $item->fecha_inspeccion->format('d-m-Y'),
            $item->lote,
            $item->guia,
            $item->sdp,
            $item->planta,

            $item->color_cubrimiento,
            $item->psi_mejilla,
            $item->brix,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }









}
