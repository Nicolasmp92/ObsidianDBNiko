<?php

namespace App\Exports\Aplicadores\VerificacionAgua;

use App\Models\Aplicadores\VerificacionAgua\VerificacionAguaMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class RegistrosVerificacionAguaExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $verificaciones                   = null;



    public function __construct($verificaciones)
    {
        $this->verificaciones                 = $verificaciones;

    }



    public function collection()
    {

        return VerificacionAguaMuestra::orderBy('id', 'asc')->where('registro_id', $this->verificaciones->id)->get();

    }





    public function headings(): array
    {


        return [
            'ID',
            'Código',
            'Temporada',
            'Fecha',
            'Exportadora',
            'Productor',
            'Campo',
            'CSG',
            'Especie',
            'Variedad',
            'Verificador',
            'Turno',

            //MUESTRA
            'Fecha Muestra',
            'Hora',
            'Punto',
            'PPM Cloro',
            'Temperatura',
            'PPM Ácido Peracético',
            'Turbidez  NTU',
            'PH',
            'MV',
            'Acción Correctiva',


        ];


    }




    /**
    * @var VerificacionAguaMuestra $item
    */





    public function map($item): array
    {

        return [
            $item->id,
            $item->codigo,
            $item->temporada,
            $item->fecha->format('d-m-Y'),
            $item->exportadora,
            $item->productor,
            $item->campo,
            $item->csg,
            $item->especie,
            $item->variedad,
            $item->verificador,
            $item->turno,

            //MUESTRA
            $item->fecha_muestra->format('d-m-Y'),
            $item->hora,
            $item->punto,
            $item->ppm_cloro,
            $item->temperatura,
            $item->ppm_acido_peracetico,
            $item->turbidez_ntu,
            $item->ph,
            $item->mv,
            $item->accion_correctiva,
        ];

    }



    public function chunkSize(): int
    {
        return 50;
    }



}
