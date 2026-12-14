<?php

namespace App\Exports\Sadema\CamaraMantencion;

use App\Models\Sadema\CamaraMantencion\CamaraMantencionMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class RegistrosCamaraMantencionExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */



    private $preFrios                   = null;



    public function __construct($preFrios)
    {
        $this->preFrios                 = $preFrios;

    }



    public function collection()
    {

        return CamaraMantencionMuestra::orderBy('id', 'asc')->where('registro_id', $this->preFrios->id)->get();

    }





    public function headings(): array
    {


        return [
            'ID',
            'Código',
            'Temporada',
            'Fecha',
            'Hora Inicio',
            'Cámara',
            'Operador Inicio',
            'Operador Término',
            'Hora Muestra',
            'Especie',
            'Variedad',
            'Envase',
            'Fecha Emb/Recep',
            'Folio/Lote',
            'Deshielo',
            'T° Pulpa',
            'T° Pulpa',
            'T° Ambiente',
            'Observaciones',

        ];


    }




    /**
    * @var CamaraMantencionMuestra $item
    */





    public function map($item): array
    {

        return [
            $item->id,
            $item->codigo,
            $item->temporada,
            $item->fecha->format('d-m-Y'),
            $item->hora_inicio,
            $item->camara,
            $item->operador_inicio,
            $item->operador_termino,
            $item->hora,
            $item->especie,
            $item->variedad,
            $item->envase,
            $item->fecha_embalaje->format('d-m-Y'),
            $item->folio_lote,
            $item->deshielo,
            $item->temp_pulpa_1,
            $item->temp_pulpa_2,
            $item->temp_ambiente,
            $item->observaciones_muestra,
        ];

    }



    public function chunkSize(): int
    {
        return 50;
    }




}
