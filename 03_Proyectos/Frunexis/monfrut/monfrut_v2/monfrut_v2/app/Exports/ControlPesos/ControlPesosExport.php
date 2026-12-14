<?php

namespace App\Exports\ControlPesos;

use App\Models\ControlPesos\ControlPesoMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class ControlPesosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $controlPesos                   = null;


    public function __construct($controlPesos)
    {
        $this->controlPesos                 = $controlPesos;

    }





    public function collection()
    {

        return  ControlPesoMuestra::where('control_peso_id', $this->controlPesos->id)->get();


    }






    public function headings(): array
    {
        return [
            'Fecha',
            'Turno',
            'Especie',
            'Exportadora',
            'Planta',
            'Embalaje',
            'Peso STD',
            'Tara Grs',
            'Hora',
            'Peso Net. Grs',
            'Peso Net. Kg',
            'Peso Bruto Grs',
            'Peso Bruto Kg',
            'N° Proceso',
            'Calibre',
            'Nota',
        ];

    }




    /**
    * @var ControlPesoMuestra $item
    */





    public function map($item): array
    {

        if($item->nota == 1){
            $nota = 'SOBRE MIN';
        } else {
            $nota = 'BAJO MIN';
        }

        return [
            $item->fecha->format('d-m-Y'),
            $item->turno,
            $item->especie,
            $item->exportadora,
            $item->planta,
            $item->embalaje,
            $item->peso_std,
            $item->tara_gramos,
            $item->hora,
            $item->peso_neto_gramos,
            $item->peso_neto_kg,
            $item->peso_bruto_gramos,
            $item->peso_bruto_kg,
            $item->proceso,
            $item->calibre,
            $nota,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }












}
