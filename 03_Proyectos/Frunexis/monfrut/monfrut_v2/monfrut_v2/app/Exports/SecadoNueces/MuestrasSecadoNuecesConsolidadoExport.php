<?php

namespace App\Exports\SecadoNueces;

use App\Models\SecadoNueces\Control\ControlHumedadMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class MuestrasSecadoNuecesConsolidadoExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestSecador             = null;
    private $RequestVariedades          = null;
    private $RequestExportadoras        = null;
    private $RequestProductores         = null;
    private $RequestCSG                 = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestSecador, $RequestVariedades, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestSecador              = $RequestSecador;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCSG                  = $RequestCSG;
        $this->RequestCodigo               = $RequestCodigo;

    }



    public function collection()
    {


        //Procesos
        return ControlHumedadMuestra::whereBetween('fecha_inicio', [$this->fromDate, $this->toDate])
            ->Secador($this->RequestSecador)
            ->Variedades($this->RequestVariedades)
            ->Exportadoras($this->RequestExportadoras)
            ->Productores($this->RequestProductores)
            ->CSG($this->RequestCSG)
            ->Codigo($this->RequestCodigo)
            ->orderBy('id', 'Desc')
            ->get();



    }






    public function headings(): array
    {
        return [
            'Calificación',
            'Código',
            'Exportadora',
            'Productor',
            'Campo',
            'CSG',
            'Especie',
            'Variedad',
            'Fecha Inicio',
            'Hora Inicio',
            'Fecha Término',
            'Hora Término',
            'Tipo Secador',
            'Secador',
            'Cuartel',
            'Lote Verde',
            'Lote Seco',
            'Planta',
            'Estado',
            'Fecha Muestra',
            'Hora Muestra',
            'Tipo Muestra',
            '% Humedad Arriba C+S',
            '% Humedad Abajo C+S',
            'AVG Humedad C+S',
            '% Humedad Semilla',
            'Observaciones',

        ];

    }




    /**
    * @var ControlHumedadMuestra $item
    */





    public function map($item): array
    {

        //FECHAS
        if($item->fecha_inicio != ""){

            $fechaInicio = $item->fecha_inicio->format('d-m-Y');
        } else {
            $fechaInicio = '';
        }

        if($item->fecha_termino != ""){

            $fechaTermino = $item->fecha_termino->format('d-m-Y');
        } else {
            $fechaTermino = '';
        }

        if($item->fecha_muestra != ""){

            $fechaMuestra = $item->fecha_muestra->format('d-m-Y');
        } else {
            $fechaMuestra = '';
        }

        return [
            $item->calificacion,
            $item->codigo,
            $item->exportadora,
            $item->productor,
            $item->campo,
            $item->csg,
            $item->especie,
            $item->variedad,
            $fechaInicio,
            $item->hora_inicio,
            $fechaTermino,
            $item->hora_termino,
            $item->tipo_secador,
            $item->secador,
            $item->cuartel,
            $item->lote_verde,
            $item->lote_seco,
            $item->planta,
            $item->estado,
            $fechaMuestra,
            $item->hora,
            $item->tipo_muestra,
            $item->humedad_arriba_cs,
            $item->humedad_abajo_cs,
            $item->humedad_promedio_cs,
            $item->humedad_semilla,
            $item->observaciones,

        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }





}
