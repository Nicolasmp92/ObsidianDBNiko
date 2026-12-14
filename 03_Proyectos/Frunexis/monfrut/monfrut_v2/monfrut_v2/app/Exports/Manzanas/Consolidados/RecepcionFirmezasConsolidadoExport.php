<?php

namespace App\Exports\Manzanas\Consolidados;

use App\Models\Manzana\Recepciones\ManzanaRecepcionFirmeza;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class RecepcionFirmezasConsolidadoExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestExportadoras        = null;
    private $RequestEspecies            = null;
    private $RequestVariedades           = null;
    private $RequestLote                = null;
    private $RequestGuia                = null;
    private $RequestProductores         = null;
    private $RequestCSG                 = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestVariedades, $RequestLote, $RequestGuia, $RequestProductores, $RequestCSG, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestEspecies             = $RequestEspecies;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestLote                 = $RequestLote;
        $this->RequestGuia                 = $RequestGuia;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCSG                  = $RequestCSG;
        $this->RequestCodigo               = $RequestCodigo;

    }




    public function collection()
    {


        return ManzanaRecepcionFirmeza::whereBetween('fecha_recepcion', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->RequestExportadoras)
            ->where('especie_id', $this->RequestEspecies)
            ->where('variedad_id', $this->RequestVariedades)
            ->Lote($this->RequestLote)
            ->Guia($this->RequestGuia)
            ->Productores($this->RequestProductores)
            ->CSG($this->RequestCSG)
            ->Codigo($this->RequestCodigo)
            ->orderBy('recepcion_id', 'Desc')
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
            'Cuartel',
            'Planta',

            'N° Muestra',
            'Almidón',
            'Firmeza Mín',
            'Firmeza Máx',
            'Brix',

        ];

    }




    /**
    * @var ManzanaRecepcionFirmeza $item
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
            $item->Recepcion->fecha_cosecha->format('d-m-Y'),
            $item->fecha_recepcion->format('d-m-Y'),
            $item->Recepcion->fecha_inspeccion->format('d-m-Y'),
            $item->lote,
            $item->guia,
            $item->Recepcion->sdp,
            $item->Recepcion->cuartel,
            $item->planta,

            $item->numero_muestra,
            $item->almidon,
            $item->firmeza_min,
            $item->firmeza_max,
            $item->brix,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }









}
