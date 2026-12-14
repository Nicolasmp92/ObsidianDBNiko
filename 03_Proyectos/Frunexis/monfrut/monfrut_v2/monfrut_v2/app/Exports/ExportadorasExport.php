<?php

namespace App\Exports;

use App\Models\Exportadoras\Exportadora;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class ExportadorasExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function collection()
    {
        return  Exportadora::orderBy('id', 'Desc')->get();

    }





    public function headings(): array
    {
        return [
            'ID',
            'Nombre Exportadora',
            'RUT',
            'Persona Contacto',
            'Teléfono Contacto',
            'Email Contacto',
            'Estado',
        ];

    }









    /**

    * @var Exportadora $Exportadora

    */





    public function map($Exportadora): array
    {

        return [
            $Exportadora->id,
            $Exportadora->nombre,
            $Exportadora->rut,
            $Exportadora->persona_contacto,
            $Exportadora->telefono_contacto,
            $Exportadora->email_contacto,
            $Exportadora->estado,
        ];


    }





}
