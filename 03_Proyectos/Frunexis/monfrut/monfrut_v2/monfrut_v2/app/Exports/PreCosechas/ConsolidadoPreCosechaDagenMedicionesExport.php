<?php

namespace App\Exports\PreCosechas;

use App\Models\PreCosechas\Dagen\PreCosechasDagenMedicion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class ConsolidadoPreCosechaDagenMedicionesExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestExportadoras        = null;
    private $RequestEspecie            = null;
    private $RequestProductores         = null;
    private $RequestCSG                 = null;
    private $RequestVariedades          = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestEspecie, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestEspecie             = $RequestEspecie;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCSG                  = $RequestCSG;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestCodigo               = $RequestCodigo;

    }






    public function collection()
    {


        return PreCosechasDagenMedicion::whereBetween('fecha', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->RequestExportadoras)
            ->where('especie_id', $this->RequestEspecie)
            ->Productores($this->RequestProductores)
            ->CSG($this->RequestCSG)
            ->Variedad($this->RequestVariedades)
            ->Codigo($this->RequestCodigo)
            ->orderBy('id', 'Desc')
            ->get();


    }







    public function headings(): array
    {
        return [
            "Temporada",
            "Código",
            "Exportadora",
            "Productor",
            "Campo",
            "CSG",
            "Especie",
            "Variedad",
            "Fecha Inspección",
            "Fecha Pre Cosecha",
            "ID Muestra",

            "Tipo",
            "Mejilla 1",
            "Mejilla 2",
            "Brix",
            "Observaciones",

        ];

    }




    /**
    * @var PreCosechasDagenMedicion $item
    */





    public function map($item): array
    {

        if($item->fecha_precosecha != ""){
            $fechaCosecha = $item->fecha_precosecha->format('d-m-Y');
        } else {
            $fechaCosecha = 'SIN INFO';
        }

        return [
            $item->temporada,
            $item->codigo,
            $item->exportadora,
            $item->productor,
            $item->campo,
            $item->csg,
            $item->especie,
            $item->variedad,
            $item->fecha->format('d-m-Y'),
            $fechaCosecha,
            $item->nombre_muestra,

            $item->tipo,
            $item->mejilla_1,
            $item->mejilla_2,
            $item->brix,
            $item->observaciones,

        ];

    }





    public function chunkSize(): int
    {
        return 1000;
    }




}
