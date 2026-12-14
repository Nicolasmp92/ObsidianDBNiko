<?php

namespace App\Exports\PreCosechas;

use App\Models\PreCosechas\Manzanas\PreCosechasManzanaMedicion;
use App\Models\PreCosechas\Manzanas\PreCosechasManzanaMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class ConsolidadoPreCosechaManzanasExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestExportadoras        = null;
    private $RequestEspecies            = null;
    private $RequestProductores         = null;
    private $RequestCsg                 = null;
    private $RequestVariedades          = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestEspecies, $RequestExportadoras, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestEspecies             = $RequestEspecies;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCsg                  = $RequestCsg;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestCodigo               = $RequestCodigo;

    }






    public function collection()
    {


        return PreCosechasManzanaMedicion::whereBetween('fecha', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->RequestExportadoras)
            ->where('especie_id', $this->RequestEspecies)
            ->Productores($this->RequestProductores)
            ->CSG($this->RequestCsg)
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
            "N°",
            "Peso",
            "Calibre",
            "Diámetro",
            "M 1",
            "M 2",
            "Brix",
            "Almidón",
            "Color Fondo",
            "C. Cubrimiento",
            "Categría",
            "Observaciones",

        ];

    }




    /**
    * @var PreCosechasManzanaMedicion $item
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
            $item->numero_muestra,
            $item->peso,
            $item->calibre,
            $item->diametro,
            $item->m_1,
            $item->m_2,
            $item->brix,
            $item->almidon,
            $item->color_fondo,
            $item->cubrimiento,
            $item->categoria,
            $item->observaciones,

        ];

    }





    public function chunkSize(): int
    {
        return 1000;
    }




}
