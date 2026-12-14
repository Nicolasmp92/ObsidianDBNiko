<?php

namespace App\Exports\Sadema\PreFrios;

use App\Models\Sadema\ControlPreFrio\PreFrioMuestras;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class ConsolidadoRegistrosPreFrioExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                    = null;
    private $toDate                      = null;
    private $RequestPreFrio              = null;
    private $RequestCodigo               = null;
    private $RequestEspecie              = null;



    public function __construct($fromDate, $toDate, $RequestPreFrio, $RequestCodigo, $RequestEspecie)
    {
        $this->fromDate                  = $fromDate;
        $this->toDate                    = $toDate;
        $this->RequestPreFrio            = $RequestPreFrio;
        $this->RequestCodigo             = $RequestCodigo;
        $this->RequestEspecie            = $RequestEspecie;

    }





    public function collection()
    {

            return PreFrioMuestras::whereBetween('fecha', [$this->fromDate, $this->toDate])
                ->PreFrio($this->RequestPreFrio)
                ->Codigo($this->RequestCodigo)
                ->Especie($this->RequestEspecie)
                ->orderBy('registro_id', 'Desc')
                ->orderBy('orientacion')
                ->orderBy('posicion', 'asc')
                ->get();


    }




    public function headings(): array
    {


        return [
            'ID',
            'Código',
            'Temporada',
            'Fecha',
            'Especie',
            'Tipo Embalaje',
            'Tipo Ingreso',
            'Cant. Pallets',
            'Cant. Bins',
            'Hora Inicio',
            'Hora Inversión 1',
            'Hora Reanudación 1',
            'N° Pre Frío',
            'Hora Inversión 2',
            'Hora Reanudación 2',
            'Operador Inicio',
            'Operador Término',
            'Hora Término',
            'Fecha Término',
            'Tipo Transito',
            'Orientación',
            'Posición',
            'Hora Muestra',
            'Folio',
            'T° Exterior Tunerl',
            'T° Inferior Tunel',
            'Observación',

        ];

    }




    /**
    * @var PreFrioMuestras $item
    */





    public function map($item): array
    {

        if($item->fecha_termino != ""){
            $fechaTermino = $item->fecha_termino->format('d-m-Y');
        } else {
            $fechaTermino = "";
        }

        if($item->tipo_transito == 1){
            $tipoTransito = "FOLIO PALLET";
        } else {
            $tipoTransito = 'FOLIO TRANSITORIO';
        }



        return [
            $item->id,
            $item->codigo,
            $item->temporada,
            $item->fecha->format('d-m-Y'),
            $item->especie,
            $item->tipo_embalaje,
            $item->tipo_ingreso,
            $item->cant_pallets,
            $item->cant_bins,
            $item->hora_inicio,
            $item->hora_inversion_1,
            $item->hora_reanudacion_1,
            $item->numero_prefrio,
            $item->hora_inversion_2,
            $item->hora_reanudacion_2,
            $item->operador_inicio,
            $item->operador_termino,
            $item->hora_termino,
            $fechaTermino,
            $tipoTransito,
            $item->orientacion,
            $item->posicion,
            $item->hora_muestra,
            $item->folio,
            $item->temp_exterior_tunel,
            $item->temp_interior_tunel,
            $item->observaciones_muestra,
        ];


    }



    public function chunkSize(): int
    {
        return 500;
    }




}
