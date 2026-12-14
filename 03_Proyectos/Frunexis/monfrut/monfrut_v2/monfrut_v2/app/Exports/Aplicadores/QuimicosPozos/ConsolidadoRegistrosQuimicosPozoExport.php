<?php

namespace App\Exports\Aplicadores\QuimicosPozos;

use App\Models\Aplicadores\QuimicosPozo\QuimicosPozoMuestras;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class ConsolidadoRegistrosQuimicosPozoExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */



    private $fromDate                    = null;
    private $toDate                      = null;
    private $RequestPozos                = null;
    private $RequestMaquinas             = null;
    private $RequestCodigo               = null;
    private $RequestExportadoras         = null;
    private $RequestProductores          = null;
    private $RequestCSG                  = null;
    private $RequestVariedades           = null;
    private $RequestProducto             = null;



    public function __construct($fromDate, $toDate, $RequestPozos, $RequestMaquinas, $RequestCodigo, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestVariedades, $RequestProducto)
    {
        $this->fromDate                      = $fromDate;
        $this->toDate                        = $toDate;
        $this->RequestPozos                  = $RequestPozos;
        $this->RequestMaquinas               = $RequestMaquinas;
        $this->RequestCodigo                 = $RequestCodigo;
        $this->RequestExportadoras           = $RequestExportadoras;
        $this->RequestProductores            = $RequestProductores;
        $this->RequestCSG                    = $RequestCSG;
        $this->RequestVariedades             = $RequestVariedades;
        $this->RequestProducto               = $RequestProducto;

    }





    public function collection()
    {

            return QuimicosPozoMuestras::whereBetween('fecha', [$this->fromDate, $this->toDate])
                ->Pozos($this->RequestPozos)
                ->Maquinas($this->RequestMaquinas)
                ->Codigo($this->RequestCodigo)
                ->Exportadoras($this->RequestExportadoras)
                ->Productores($this->RequestProductores)
                ->CSG($this->RequestCSG)
                ->Variedades($this->RequestVariedades)
                ->Producto($this->RequestProducto)
                ->orderBy('id', 'asc')
                ->get();


    }







    public function headings(): array
    {


        return [
            'ID',
            'Código',
            'Temporada',
            'Fecha',
            'Cant. Agua Pozo',
            'Capacidad Pozo',
            'Máquina',
            'Aplicador',
            'Turno',

            //MUESTRA
            'Fecha Muestra',
            'Hora',
            'Exportadora',
            'Productor',
            'Campo',
            'CSG',
            'Especie',
            'Variedad',
            'Producto',
            'U/M',
            'Rango Mín',
            'Rango Máx',
            'Dosis Aplicada',
            'Calificación',
            'Acción Correctiva',


        ];


    }




    /**
    * @var QuimicosPozoMuestras $item
    */





    public function map($item): array
    {

        return [
            $item->id,
            $item->codigo,
            $item->temporada,
            $item->fecha->format('d-m-Y'),
            $item->cant_agua_pozo,
            $item->capacidad_pozo,
            $item->nombre_maquina,
            $item->aplicador,
            $item->turno,

            //MUESTRA
            $item->fecha_muestra->format('d-m-Y'),
            $item->hora,
            $item->exportadora,
            $item->productor,
            $item->campo,
            $item->csg,
            $item->especie,
            $item->variedad,
            $item->producto,
            $item->unidad_medida,
            $item->rango_min,
            $item->rango_max,
            $item->dosis_aplicada,
            $item->calificacion,
            $item->accion_correctiva,
        ];

    }



    public function chunkSize(): int
    {
        return 500;
    }







}
