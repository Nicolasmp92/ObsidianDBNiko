<?php

namespace App\Exports\Cerezas\Recepciones;

use App\Models\Cerezas\Recepciones\CerezasRecepcionBrix;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class BrixRecepcionInformeExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $id                   = null;
    private $muestra              = null;



    public function __construct($id, $muestra)
    {
        $this->id                 = $id;
        $this->muestra            = $muestra;

    }





    public function collection()
    {

        return  CerezasRecepcionBrix::where('recepcion_id', $this->id)->where('numero', $this->muestra)->where('brix', '>', 0)->get();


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
            'Brix',
            'Color',
            'N° Color',

        ];

    }




    /**
    * @var CerezasRecepcionBrix $item
    */





    public function map($item): array
    {


        return [
            $item->temporada,
            'SOLIDOS SOLUBLES',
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
            $item->brix,
            $item->color,
            $item->numero_color,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }











}
