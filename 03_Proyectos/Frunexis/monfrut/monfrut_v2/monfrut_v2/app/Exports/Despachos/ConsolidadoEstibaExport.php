<?php

namespace App\Exports\Despachos;

use App\Models\Despachos\Consolidados\PlanoEstiba;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class ConsolidadoEstibaExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $fromDate                   = null;
    private $toDate                     = null;
    private $temporadaName              = null;

    private $RequestNaves               = null;
    private $RequestExportadoras        = null;
    private $RequestRecibidores         = null;
    private $RequestBooking             = null;
    private $RequestContenedor          = null;
    private $especie                    = null;
    private $planta                     = null;



    public function __construct($fromDate, $toDate, $temporadaName, $RequestNaves, $RequestExportadoras, $RequestRecibidores, $RequestBooking, $RequestContenedor, $especie, $planta)
    {
        $this->fromDate                 = $fromDate;
        $this->toDate                   = $toDate;
        $this->temporadaName            = $temporadaName;

        $this->RequestNaves             = $RequestNaves;
        $this->RequestExportadoras      = $RequestExportadoras;
        $this->RequestRecibidores       = $RequestRecibidores;
        $this->RequestBooking           = $RequestBooking;
        $this->RequestContenedor        = $RequestContenedor;
        $this->especie                  = $especie;
        $this->planta                   = $planta;

    }




    public function collection()
    {

        return  PlanoEstiba::whereBetween('fecha', [$this->fromDate, $this->toDate])
                    ->where('planta', $this->planta)
                    ->where('especie', $this->especie)
                    ->Naves($this->RequestNaves)
                    ->Exportadoras($this->RequestExportadoras)
                    ->Recibidores($this->RequestRecibidores)
                    ->Booking($this->RequestBooking)
                    ->Contenedor($this->RequestContenedor)
                    ->orderBy('id', 'Desc')
                    ->get();


    }






    public function headings(): array
    {
        return [
            'Fecha',
            'Código',
            'Nave',
            'Exportadora',
            'Recibidor',
            'Especie',
            'Puerto Salida',
            'País Destino',
            'Puerto Destino',
            'Planta',
            'N° Contenedor',
            'Instructivo',
            'Booking',
            'T° Seteo',
            'Inspector',
            'Sello Naviera',
            'Sello Planta',
            'Sello SAG',
            'Sello Lavado',
            'N° Pallet',
            'Cajas',
            'T°',
            'Termógrafo',
            'Orientación',

        ];

    }




    /**
    * @var PlanoEstiba $item
    */





    public function map($item): array
    {


        return [
            $item->fecha->format('d-m-Y'),
            $item->codigo,
            $item->nave,
            $item->exportadora,
            $item->recibidor,
            $item->especie,
            $item->puerto_salida,
            $item->pais_destino,
            $item->puerto_destino,
            $item->planta,
            $item->contenedor,
            $item->instructivo,
            $item->booking,
            $item->temperatura_seteo,
            $item->inspector,
            $item->sellos_naviera,
            $item->sellos_planta,
            $item->sellos_sag_usda,
            $item->sellos_lavado,
            $item->numero_pallet,
            $item->cajas,
            $item->temperatura,
            $item->termografo,
            $item->orientacion,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }









}
