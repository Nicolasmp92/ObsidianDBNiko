<?php

namespace App\Exports\Carozos\Consolidados;

use App\Models\Carozos\Procesos\CarozosProcesoPesosEnvases;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class PesosProcesosConsolidadoExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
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
    private $RequestProcesos            = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestEspecies             = $RequestEspecies;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCsg                  = $RequestCsg;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestProcesos             = $RequestProcesos;
        $this->RequestCodigo               = $RequestCodigo;

    }



    public function collection()
    {


        //Procesos
        return CarozosProcesoPesosEnvases::whereBetween('fecha_proceso', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->RequestExportadoras)
            ->where('especie_id', $this->RequestEspecies)
            ->Exportadoras($this->RequestExportadoras)
            ->Productores($this->RequestProductores)
            ->Csg($this->RequestCsg)
            ->Variedad($this->RequestVariedades)
            ->Proceso($this->RequestProcesos)
            ->Codigo($this->RequestCodigo)
            ->orderBy('id', 'Desc')
            ->get();



    }






    public function headings(): array
    {
        return [
            'N° Proceso',
            'Código',
            'Exportadora',
            'Productor',
            'CSG',
            'Temporada',
            'Especie',
            'Variedad',
            'Fecha Proceso',
            'Planta',

            'Hora',
            'Embalaje',
            'T. Envase',
            'Peso MÍN (Gr)',
            'Peso 1',
            'Peso 2',
            'Peso 3',
            'Peso 4',
            'Peso 5',
            'Peso 6',
            'Peso 7',
            'Peso 8',
            'Peso 9',
            'Peso 10',
            '% Aceptado',
            'Observaciones',

        ];

    }




    /**
    * @var CarozosProcesoPesosEnvases $item
    */





    public function map($item): array
    {


        return [
            $item->proceso,
            $item->codigo,
            $item->exportadora,
            $item->productor,
            $item->csg,
            $item->temporada,
            $item->especie,
            $item->variedad,
            $item->fecha_proceso->format('d-m-Y'),
            $item->planta,

            $item->hora,
            $item->embalaje,
            $item->tipo_envase,
            $item->peso_min,
            $item->peso_1,
            $item->peso_2,
            $item->peso_3,
            $item->peso_4,
            $item->peso_5,
            $item->peso_6,
            $item->peso_7,
            $item->peso_8,
            $item->peso_9,
            $item->peso_10,
            $item->aceptado_porcent,
            $item->observaciones,

        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }




}
