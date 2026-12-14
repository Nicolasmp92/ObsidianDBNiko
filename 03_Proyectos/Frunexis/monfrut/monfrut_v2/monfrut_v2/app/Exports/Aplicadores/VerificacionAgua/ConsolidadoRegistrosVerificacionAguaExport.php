<?php

namespace App\Exports\Aplicadores\VerificacionAgua;

use App\Models\Aplicadores\VerificacionAgua\VerificacionAguaMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;


class ConsolidadoRegistrosVerificacionAguaExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                    = null;
    private $toDate                      = null;
    private $RequestExportadoras         = null;
    private $RequestProductores          = null;
    private $RequestCSG                  = null;
    private $RequestEspecies             = null;
    private $RequestVariedades           = null;
    private $RequestCodigo               = null;



    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestProductores, $RequestCSG, $RequestEspecies, $RequestVariedades, $RequestCodigo)
    {
        $this->fromDate                      = $fromDate;
        $this->toDate                        = $toDate;
        $this->RequestExportadoras           = $RequestExportadoras;
        $this->RequestProductores            = $RequestProductores;
        $this->RequestCSG                    = $RequestCSG;
        $this->RequestEspecies               = $RequestEspecies;
        $this->RequestVariedades             = $RequestVariedades;
        $this->RequestCodigo                 = $RequestCodigo;

    }





    public function collection()
    {

            return VerificacionAguaMuestra::whereBetween('fecha', [$this->fromDate, $this->toDate])
                ->Exportadoras($this->RequestExportadoras)
                ->Productores($this->RequestProductores)
                ->CSG($this->RequestCSG)
                ->Especies($this->RequestEspecies)
                ->Variedades($this->RequestVariedades)
                ->Codigo($this->RequestCodigo)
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
        return 500;
    }








}
