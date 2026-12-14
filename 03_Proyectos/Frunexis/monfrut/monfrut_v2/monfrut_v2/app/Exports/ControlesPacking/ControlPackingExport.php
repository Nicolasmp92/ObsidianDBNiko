<?php

namespace App\Exports\ControlesPacking;

use App\Models\ControlesPacking\Temperaturas\TempControlPacking;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class ControlPackingExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;

    private $RequestEspecies            = null;
    private $RequestVariedades          = null;
    private $RequestExportadoras        = null;
    private $RequestProductores         = null;
    private $RequestCSG                 = null;



    public function __construct($fromDate, $toDate, $RequestEspecies, $RequestVariedades, $RequestExportadoras, $RequestProductores, $RequestCSG)
    {
        $this->fromDate                 = $fromDate;
        $this->toDate                   = $toDate;

        $this->RequestEspecies          = $RequestEspecies;
        $this->RequestVariedades        = $RequestVariedades;
        $this->RequestExportadoras      = $RequestExportadoras;
        $this->RequestProductores       = $RequestProductores;
        $this->RequestCSG               = $RequestCSG;

    }



    public function collection()
    {

        return  TempControlPacking::whereBetween('fecha', [$this->fromDate, $this->toDate])
            ->Especies($this->RequestEspecies)
            ->Variedades($this->RequestVariedades)
            ->Exportadoras($this->RequestExportadoras)
            ->Productores($this->RequestProductores)
            ->CSG($this->RequestCSG)
            ->get();


    }



    public function headings(): array
    {
        return [
            'ID',
            'Fecha',
            'Especie',
            'Variedad',
            'Expotador',
            'CSG',
            'Campo/Predio',
            'Productor',
            'Planta',
            'Hora',
            'Lote',
            'T° Ambiente Packing',
            'T° Agua Vaciado',
            'T° Agua Corta Pedicelo',
            'T° Agua Fungicida',
            'T° 1 - Pulpa Try Pack',
            'T° 2 - Pulpa Try Pack',
            'T° 3 - Pulpa Try Pack',
            'T° 4 - Pulpa Try Pack',
            'T° 5 - Pulpa Try Pack',
            'T° 6 - Pulpa Try Pack',
            'T° 1 - Pulpa Sellado',
            'T° 2 - Pulpa Sellado',
            'T° 3 - Pulpa Sellado',
            'T° 4 - Pulpa Sellado',
            'T° 5 - Pulpa Sellado',
            'T° Ambiente Sellado',
            'T° Ambiente Paletizado',
            'H. Relativa Paletizado',
            'T° 1 - Pulpa Paletizado',
            'T° 2 - Pulpa Paletizado',
            'Observaciones',

        ];

    }




    /**
    * @var TempControlPacking $item
    */





    public function map($item): array
    {


        return [
            $item->id,
            $item->fecha->format('d-m-Y'),
            $item->especie,
            $item->variedad,
            $item->exportadora,
            $item->csg,
            $item->campo,
            $item->productor,
            $item->planta,
            $item->hora,
            $item->lote,

            $item->temp_ambiente_packing,
            $item->temp_agua_vaciado,
            $item->temp_agua_corta_pedicelo,
            $item->temp_agua_fungicida,
            $item->temp_pulpa_trypack_1,
            $item->temp_pulpa_trypack_2,
            $item->temp_pulpa_trypack_3,
            $item->temp_pulpa_trypack_4,
            $item->temp_pulpa_trypack_5,
            $item->temp_pulpa_trypack_6,
            $item->temp_pulpa_sellado_1,
            $item->temp_pulpa_sellado_2,
            $item->temp_pulpa_sellado_3,
            $item->temp_pulpa_sellado_4,
            $item->temp_pulpa_sellado_5,
            $item->temp_ambiente_sellado,
            $item->temp_ambiente_paletizado,
            $item->humedad_relativa_paletizado,
            $item->temp_pulpa_paletizado_1,
            $item->temp_pulpa_paletizado_2,

            $item->observaciones,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }







}
