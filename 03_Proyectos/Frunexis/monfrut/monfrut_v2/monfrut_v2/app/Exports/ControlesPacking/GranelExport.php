<?php

namespace App\Exports\ControlesPacking;

use App\Models\ControlesPacking\Temperaturas\TempGranel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class GranelExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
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

        return  TempGranel::whereBetween('fecha', [$this->fromDate, $this->toDate])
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
            'Fecha Recepción',
            'Expotador',
            'Productor',
            'CSG',
            'Campo/Predio',
            'Especie',
            'Variedad',
            'Planta',
            'N° Cámara',
            'Hora',
            'Lote',
            'HR',
            'T° Cámara',
            'T° Pulpa',
            'T° Pulpa',
            'T° Pulpa',
            'Observaciones',

        ];

    }




    /**
    * @var TempGranel $item
    */





    public function map($item): array
    {


        return [
            $item->id,
            $item->fecha->format('d-m-Y'),
            $item->fecha_recepcion->format('d-m-Y'),
            $item->exportadora,
            $item->productor,
            $item->csg,
            $item->campo,
            $item->especie,
            $item->variedad,
            $item->planta,
            $item->numero_camara,
            $item->hora,
            $item->lote,
            $item->hr_hr,
            $item->temperatura_camara,
            $item->temperatura_pulpa_1,
            $item->temperatura_pulpa_2,
            $item->temperatura_pulpa_3,
            $item->observaciones,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }






}
