<?php

namespace App\Exports\Contramuestras;

use App\Models\Contramuestras\Cerezas\CerezasContramuestra;
use App\Models\Especies\Especie;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class CerezasContramuestrasExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{

    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestProductores         = null;
    private $RequestCSG                 = null;
    private $RequestVariedades          = null;
    private $Exportadora                = null;



    public function __construct($fromDate, $toDate, $RequestProductores, $RequestCSG, $RequestVariedades, $Exportadora)
    {
        $this->fromDate                 = $fromDate;
        $this->toDate                   = $toDate;
        $this->RequestProductores       = $RequestProductores;
        $this->RequestCSG               = $RequestCSG;
        $this->RequestVariedades        = $RequestVariedades;
        $this->Exportadora              = $Exportadora;

    }






    public function collection()
    {

            $especie = Especie::Find(1);

            return CerezasContramuestra::whereBetween('fecha_inspeccion', [$this->fromDate, $this->toDate])
                ->where('exportadora_id', $this->Exportadora)
                ->where('especie_id', $especie->id)
                ->Productores($this->RequestProductores)
                ->CSG($this->RequestCSG)
                ->Variedad($this->RequestVariedades)
                ->orderBy('id', 'Desc')
                ->get();



    }








    public function headings(): array
    {
        return [
            'ID',
            'Exportadora',
            'Productor',
            'CSG',
            'Campo',
            'Especie',
            'Variedad',
            'Embalaje',
            'Etiqueta',
            'Peso STD',
            'Inspector',
            'Fecha Proceso',
            'Fecha Inspección',
            'Planta',
            'Temporada',
            'T°',
            '° Brix',
            'Frutos Muestra',
            'Lote',
            'Peso Proceso',
            'Peso Inspección',
            'Apariencia Apertura',
            'Condición Pedicelar',
            'Calibre',
            'Sobre Calibre',
            'Bajo Calibre',
            'Calibre OK',
            'Falta de Color',
            'Deformes',
            'Frutos Dobles',
            'Manchas',
            'Golpe de Sol',
            'Russet',
            'Sutura Completa',
            'Virosis',
            'Otros Calidad',
            'Sum. Calidad',
            'Ausencia Pedicelo',
            'Deshi. Fruto',
            'Deshi. Pedicelo Leve',
            'Deshi. Pedicelo Severo',
            'Frutos Blandos',
            'Heridas Abiertas',
            'Herida Cicatrizada',
            'Machucones',
            'Partiduras',
            'Partidura Apical',
            'Partidura Estrella',
            'Pitting Leve',
            'Pitting Severo',
            'Piel de Lagarto',
            'Daño por Insectos',
            'Pudrición',
            'Daño por Pájaros',
            'Residuos Productos',
            'Sobremadurez',
            'Sutura Abierta',
            'Daño Químico',
            'Otros Condición',
            'Sum. Condición',
            'Frutos Sanos',
            'Total Defectos',

        ];

    }


       /**
    * @var CerezasContramuestra $item
    */




    public function map($item): array
    {


        return [
            $item->id,
            $item->Exportadora->nombre,
            $item->Productor->razon_social,
            $item->Campo->csg,
            $item->Campo->nombre,
            $item->Especie->nombre,
            $item->Variedad->nombre,
            $item->embalaje,
            $item->etiqueta,
            $item->peso_std,
            $item->inspector,
            $item->fecha_proceso->format('d-m-Y'),
            $item->fecha_inspeccion->format('d-m-Y'),
            $item->planta,
            $item->temporada,
            $item->temperatura,
            $item->brix,
            $item->frutos_muestra,
            $item->lote,
            $item->peso_proceso,
            $item->peso_inspeccion,
            $item->apariencia_apertura,
            $item->condicion_pedicelar,
            $item->calibre,
            $item->sobre_calibre_porcent,
            $item->bajo_calibre_porcent,
            $item->calibre_ok_porcen,
            $item->falta_color_porcent,
            $item->deformes_porcent,
            $item->dobles_porcent,
            $item->manchas_porcent,
            $item->golpe_sol_porcent,
            $item->russet_porcent,
            $item->sutura_completa_porcent,
            $item->virosis_porcent,
            $item->otros_calidad_porcent,
            $item->sum_calidad,
            $item->ausencia_pedicelo_porcent,
            $item->deshidratacion_porcent,
            $item->deshidratacion_pedicelo_leve_porcent,
            $item->deshidratacion_pedicelo_severo_porcent,
            $item->blandos_porcent,
            $item->heridas_porcent,
            $item->cicatrizadas_porcent,
            $item->machucones_porcent,
            $item->partiduras_porcent,
            $item->partidura_apical_porcent,
            $item->partidura_estrella_porcent,
            $item->pitting_leve_porcent,
            $item->pitting_severo_porcent,
            $item->piel_lagarto_porcent,
            $item->dano_insecto_porcent,
            $item->pudricion_porcent,
            $item->dano_pajaros_porcent,
            $item->residuos_porcent,
            $item->sobremadurez_porcent,
            $item->sutura_abierta_porcent,
            $item->dano_quimico_porcent,
            $item->otros_condicion_porcent,
            $item->sum_condicion,
            $item->frutos_sanos_porcent,
            $item->total_defectos,
        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }









}
