<?php

namespace App\Exports\ControlesPacking;

use App\Models\ControlesPacking\Temperaturas\TempVaciado;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class VaciadoExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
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

        return  TempVaciado::whereBetween('fecha', [$this->fromDate, $this->toDate])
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
            'Tiempo Vaciado Bins',
            'T° 1 - Pulpa Salida de Cámara',
            'T° 2 - Pulpa Salida de Cámara',
            'T° 3 - Pulpa Salida de Cámara',
            'T° 4 - Pulpa Salida de Cámara',
            'T° 5 - Pulpa Salida de Cámara',
            'T° 1 - al Cargar Línea',
            'T° 2 - al Cargar Línea',
            'T° 3 - al Cargar Línea',
            'T° 4 - al Cargar Línea',
            'T° 5 - al Cargar Línea',
            'Observaciones',

        ];

    }




    /**
    * @var TempVaciado $item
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

            $item->tiempo_vaciado_bins,
            $item->temp_salida_camara_1,
            $item->temp_salida_camara_2,
            $item->temp_salida_camara_3,
            $item->temp_salida_camara_4,
            $item->temp_salida_camara_5,
            $item->temp_cargar_linea_1,
            $item->temp_cargar_linea_2,
            $item->temp_cargar_linea_3,
            $item->temp_cargar_linea_4,
            $item->temp_cargar_linea_5,

            $item->observaciones,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }






}
