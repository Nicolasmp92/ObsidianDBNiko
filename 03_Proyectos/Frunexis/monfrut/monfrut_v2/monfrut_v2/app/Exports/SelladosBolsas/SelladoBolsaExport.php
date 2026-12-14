<?php

namespace App\Exports\SelladosBolsas;

use App\Models\SelladosBolsas\SelladoBolsaMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class SelladoBolsaExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */

    private $fromDate                   = null;
    private $toDate                     = null;

    private $RequestEspecies            = null;
    private $exportadora                = null;


    public function __construct($fromDate, $toDate, $RequestEspecies, $exportadora)
    {
        $this->fromDate                 = $fromDate;
        $this->toDate                   = $toDate;

        $this->RequestEspecies          = $RequestEspecies;
        $this->exportadora      = $exportadora;

    }



    public function collection()
    {

        return   SelladoBolsaMuestra::whereBetween('fecha', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->exportadora->id)
            ->Especies($this->RequestEspecies)
            ->get();


    }



    public function headings(): array
    {
        return [
            'ID',
            'Fecha',
            'Turno',
            'Especie',
            'Expotador',
            'Planta',
            'Embalaje',
            'Etiqueta',
            'Peso STD',
            'Tipo Transporte',
            'Hora',
            'N° Selladora',
            'Calificación',
            'Observaciones',
        ];

    }


    /**
    * @var SelladoBolsaMuestra $item
    */





    public function map($item): array
    {


        return [
            $item->id,
            $item->fecha->format('d-m-Y'),
            $item->turno,
            $item->especie,
            $item->exportadora,
            $item->planta,
            $item->embalaje,
            $item->etiqueta,
            $item->peso_std,
            $item->tipo_transporte,
            $item->hora,
            $item->numero_selladora,
            $item->calificacion,
            $item->observaciones,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }












}
