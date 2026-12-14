<?php

namespace App\Exports\Dagen\Recepciones;

use App\Models\Dagen\Recepciones\DagenRecepcionFirmeza;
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

        return  DagenRecepcionFirmeza::where('recepcion_id', $this->id)->where('numero', $this->muestra)->get();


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
