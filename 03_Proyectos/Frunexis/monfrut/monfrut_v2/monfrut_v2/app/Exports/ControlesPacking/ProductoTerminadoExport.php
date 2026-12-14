<?php

namespace App\Exports\ControlesPacking;

use App\Models\ControlesPacking\Temperaturas\TempProductoTerminado;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class ProductoTerminadoExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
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

        return  TempProductoTerminado::whereBetween('fecha', [$this->fromDate, $this->toDate])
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
            'Fecha Embalaje',
            'Especie',
            'Variedad',
            'Expotador',
            'CSG',
            'Campo/Predio',
            'Productor',
            'Planta',
            'Hora',
            'Embalaje',
            'Etiqueta',
            'N° Cámara',
            'T° Ambiente',
            'N° Pallet',
            'T° Pulpa',
            'Humedad Relativa',
            'Observaciones',

        ];

    }




    /**
    * @var TempProductoTerminado $item
    */





    public function map($item): array
    {


        return [
            $item->id,
            $item->fecha->format('d-m-Y'),
            $item->fecha_embalaje->format('d-m-Y'),
            $item->especie,
            $item->variedad,
            $item->exportadora,
            $item->csg,
            $item->campo,
            $item->productor,
            $item->planta,
            $item->hora,
            $item->embalaje,
            $item->etiqueta,
            $item->numero_camara,
            $item->temperatura_ambiente,
            $item->numero_pallet,
            $item->temperatura_pulpa,
            $item->humedad_relativa,

            $item->observaciones,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }







}
