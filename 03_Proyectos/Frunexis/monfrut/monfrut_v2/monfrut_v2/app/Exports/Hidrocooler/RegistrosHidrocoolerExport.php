<?php

namespace App\Exports\Hidrocooler;

use App\Models\Hidrocooler\HidrocoolerDetalle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class RegistrosHidrocoolerExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $hidrocooler                   = null;



    public function __construct($hidrocooler)
    {
        $this->hidrocooler                 = $hidrocooler;

    }



    public function collection()
    {

        return HidrocoolerDetalle::where('registro_id', $this->hidrocooler->id)->get();

    }




    public function headings(): array
    {


        return [
            'Fecha',
            'Responsable',
            'Fecha Revisión',
            'Exportadora',
            'Lote',
            'Especie',
            'Variedad',
            'Hora Recepción',
            'Hora Inicio',
            'Velocidad Cadena',
            'Tiempo (Min)',
            'T° Agua',
            'T° P. Entrada',
            'T° P. Salida A.',
            'T° P. Salida M.',
            'T° P. Salida B.',
            'PPM',
            'PH',
            'MV',
            'Turbidez NTU',
            'Acción Correctiva',

        ];

    }




    /**
    * @var HidrocoolerDetalle $item
    */





    public function map($item): array
    {

        return [
            $item->fecha->format('d-m-Y'),
            $item->responsable,
            $item->fecha_revision->format('d-m-Y'),
            $item->exportadora,
            $item->lote,
            $item->especie,
            $item->variedad,
            $item->hora_recepcion,
            $item->hora_inicio,
            $item->velocidad_cadena,
            $item->tiempo,
            $item->temp_agua,
            $item->temp_pulpa_entrada,
            $item->temp_pulpa_salida_alto,
            $item->temp_pulpa_salida_medio,
            $item->temp_pulpa_salida_bajo,
            $item->cloro_ppm,
            $item->cloro_ph,
            $item->cloro_mv,
            $item->turbidez_ntu,
            $item->accion_correctiva,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }




}
