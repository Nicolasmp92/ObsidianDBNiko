<?php



namespace App\Exports;



use App\Models\Productores\ProductorCampo;

use Maatwebsite\Excel\Concerns\FromCollection;

use Maatwebsite\Excel\Concerns\WithMapping;

use Maatwebsite\Excel\Concerns\WithHeadings;

use Maatwebsite\Excel\Concerns\ShouldAutoSize;







class ProductoresExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize

{



    /**

    * @return \Illuminate\Support\Collection

    */

    public function collection()

    {

        return  ProductorCampo::orderBy('productor_id')->get();

    }









    public function headings(): array

    {

        return [

            'ID',
            'Campo/Predio',
            'CSG',
            'GGN',
            'Exportadora',
            'Razón Social',
            'RUT',
            'Dirección',
            'Comuna',
            'Provincia',
            'Región',
            'Contacto',
            'Email',
            'Teléfono',

        ];

    }



    /**

    * @var ProductorCampo $ProductorCampo

    */





    public function map($ProductorCampo): array
    {

        return [

            $ProductorCampo->Productor->id,
            $ProductorCampo->nombre,
            $ProductorCampo->csg,
            $ProductorCampo->ggn,
            $ProductorCampo->Productor->Exportadora->nombre,
            $ProductorCampo->Productor->razon_social,
            $ProductorCampo->Productor->rut,
            $ProductorCampo->Productor->direccion,
            $ProductorCampo->Productor->comuna,
            $ProductorCampo->Productor->provincia,
            $ProductorCampo->Productor->region,
            $ProductorCampo->Productor->persona_contacto,
            $ProductorCampo->Productor->email_contacto,
            $ProductorCampo->Productor->telefono_contacto,

        ];



    }

























}

