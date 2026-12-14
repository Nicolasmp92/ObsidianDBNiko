<?php

namespace App\Exports\Aplicadores\QuimicosPozos;

use App\Models\Aplicadores\QuimicosPozo\QuimicosPozoMuestras;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class RegistrosQuimicosPozosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */




    private $quimicosPozos                   = null;



    public function __construct($quimicosPozos)
    {
        $this->quimicosPozos                 = $quimicosPozos;

    }



    public function collection()
    {

        return QuimicosPozoMuestras::orderBy('id', 'asc')->where('registro_id', $this->quimicosPozos->id)->get();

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
        return 50;
    }





}
