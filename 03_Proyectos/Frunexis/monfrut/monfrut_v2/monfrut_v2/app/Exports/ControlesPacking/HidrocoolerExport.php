<?php

namespace App\Exports\ControlesPacking;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use App\Models\ControlesPacking\Temperaturas\TempHidrocooler;






class HidrocoolerExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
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

        return  TempHidrocooler::whereBetween('fecha', [$this->fromDate, $this->toDate])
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
            'Expotador',
            'Productor',
            'CSG',
            'Campo/Predio',
            'Lote',
            'Especie',
            'Variedad',
            'Planta',
            'Hr Recepción',
            'Hr Hidro.',
            'T° Agua',
            'T° Pulpa Ingreso',
            'T° Pulpa Ingreso',
            'T° Pulpa Ingreso',
            'T° Pulpa Salida',
            'T° Pulpa Salida',
            'T° Pulpa Salida',
            'Tiempo Hidro',
            'Velocidad Cadena',
            'Observaciones',

        ];

    }




    /**
    * @var TempHidrocooler $item
    */





    public function map($item): array
    {


        return [
            $item->id,
            $item->fecha->format('d-m-Y'),
            $item->exportadora,
            $item->productor,
            $item->csg,
            $item->campo,
            $item->lote,
            $item->especie,
            $item->variedad,
            $item->planta,
            $item->hora_recepcion,
            $item->hora_hidrocooler,
            $item->temperatura_agua,
            $item->pulpa_ingreso_1,
            $item->pulpa_ingreso_2,
            $item->pulpa_ingreso_3,
            $item->pulpa_salida_1,
            $item->pulpa_salida_2,
            $item->pulpa_salida_3,
            $item->tiempo_hidro,
            $item->velocidad_cadena,
            $item->observaciones,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }













}
