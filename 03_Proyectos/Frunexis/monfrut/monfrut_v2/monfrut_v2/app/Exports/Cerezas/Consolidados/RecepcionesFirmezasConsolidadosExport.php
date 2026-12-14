<?php

namespace App\Exports\Cerezas\Consolidados;

use App\Models\Cerezas\Recepciones\CerezasRecepcionFirmeza;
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
    private $RequestLote                = null;
    private $RequestGuia                = null;
    private $RequestProductores         = null;
    private $RequestCsg                 = null;
    private $RequestVariedades          = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestLote, $RequestGuia, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestLote                 = $RequestLote;
        $this->RequestGuia                 = $RequestGuia;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCsg                  = $RequestCsg;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestCodigo               = $RequestCodigo;

    }





    public function collection()
    {

          //Recepcion Firmezas
          return CerezasRecepcionFirmeza::whereBetween('fecha_recepcion', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->RequestExportadoras)
            ->Lote($this->RequestLote)
            ->Guia($this->RequestGuia)
            ->Productores($this->RequestProductores)
            ->CSG($this->RequestCsg)
            ->Variedad($this->RequestVariedades)
            ->Codigo($this->RequestCodigo)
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
            'Firmeza',
            'Color',
            'N° Color',

        ];

    }




    /**
    * @var CerezasRecepcionFirmeza $item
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
            $item->firmeza,
            $item->color,
            $item->numero_color,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }





}
