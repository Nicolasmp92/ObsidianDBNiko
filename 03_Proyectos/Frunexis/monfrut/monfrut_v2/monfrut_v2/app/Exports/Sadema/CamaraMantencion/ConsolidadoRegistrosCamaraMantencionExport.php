<?php

namespace App\Exports\Sadema\CamaraMantencion;

use App\Models\Sadema\CamaraMantencion\CamaraMantencionMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class ConsolidadoRegistrosCamaraMantencionExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */



    private $fromDate                    = null;
    private $toDate                      = null;
    private $RequestCamara               = null;
    private $RequestCodigo               = null;
    private $RequestEspecie              = null;
    private $RequestVariedad             = null;



    public function __construct($fromDate, $toDate, $RequestCamara, $RequestCodigo, $RequestEspecie, $RequestVariedad)
    {
        $this->fromDate                  = $fromDate;
        $this->toDate                    = $toDate;
        $this->RequestCamara             = $RequestCamara;
        $this->RequestCodigo             = $RequestCodigo;
        $this->RequestEspecie            = $RequestEspecie;
        $this->RequestVariedad           = $RequestVariedad;

    }





    public function collection()
    {

            return CamaraMantencionMuestra::whereBetween('fecha', [$this->fromDate, $this->toDate])
                ->Camara($this->RequestCamara)
                ->Codigo($this->RequestCodigo)
                ->Especie($this->RequestEspecie)
                ->Variedad($this->RequestVariedad)
                ->orderBy('registro_id', 'Desc')
                ->orderBy('id', 'asc')
                ->get();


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
    * @var PreFrioMuestras $item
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
        return 500;
    }





}
