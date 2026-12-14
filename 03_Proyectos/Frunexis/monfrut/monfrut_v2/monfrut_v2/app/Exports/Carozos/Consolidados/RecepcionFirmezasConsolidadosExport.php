<?php

namespace App\Exports\Carozos\Consolidados;

use App\Models\Carozos\Recepciones\CarozosRecepcionFirmeza;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class RecepcionFirmezasConsolidadosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestExportadoras        = null;
    private $RequestEspecies            = null;
    private $RequestLotes               = null;
    private $RequestGuias                = null;
    private $RequestProductores         = null;
    private $RequestCsg                 = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestLotes, $RequestGuias, $RequestProductores, $RequestCsg, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestEspecies             = $RequestEspecies;
        $this->RequestLotes                = $RequestLotes;
        $this->RequestGuias                = $RequestGuias;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCsg                  = $RequestCsg;
        $this->RequestCodigo               = $RequestCodigo;

    }



    public function collection()
    {


        return CarozosRecepcionFirmeza::whereBetween('fecha_recepcion', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->RequestExportadoras)
            ->where('especie_id', $this->RequestEspecies)
            ->Lotes($this->RequestLotes)
            ->Guias($this->RequestGuias)
            ->Productores($this->RequestProductores)
            ->CSG($this->RequestCsg)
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
            'Planta',
            'Color Cubrimiento',
            'Color Fondo',
            'Firmeza Hombros',
            'Mejilla 1',
            'Mejilla 2',
            'Firmeza Punta',
            'Firmeza Sutura',
            'Brix',

        ];

    }




    /**
    * @var CarozosRecepcionFirmeza $item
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
            $item->color_fondo,
            $item->firmeza_hombros,
            $item->mejilla_1,
            $item->mejilla_2,
            $item->firmeza_punta,
            $item->firmeza_sutura,
            $item->brix,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }










}
