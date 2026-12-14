<?php

namespace App\Exports\Manzanas\Recepciones;

use App\Models\Manzana\Recepciones\ManzanaRecepcionFirmeza;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class FirmezasRecepcionInformeExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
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

        return  ManzanaRecepcionFirmeza::where('recepcion_id', $this->id)->where('numero', $this->muestra)->get();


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
            'Planta',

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
            $item->planta,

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
