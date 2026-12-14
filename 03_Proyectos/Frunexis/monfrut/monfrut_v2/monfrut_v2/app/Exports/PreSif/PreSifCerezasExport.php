<?php

namespace App\Exports\PreSif;

use App\Models\PreSif\CerezasPreSifDetalle;
use App\Models\Temporadas\UsoTemporada;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PreSifCerezasExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $preSif = null;

    public function __construct($preSif)
    {
        $this->preSif = $preSif;

    }


    public function collection()
    {

        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        return  CerezasPreSifDetalle::whereBetween('fecha_proceso', [$fromDate, $toDate])->where('presif_id',  $this->preSif->id)->orderBy('proceso')->get();

    }





    public function headings(): array
    {
        return [
            // 'Hora',
            'N° Proc.',
            'Especie',
            'Variedad',
            'Exportador',
            'Productor',
            'CSG',
            'Lote',
            'Estimado Exportación(%)',
            'Light (%)',
            'Dark (%)',
            'Dark Dark  (%)',
            'Preca. (%)',
            'L (%)',
            'XL (%)',
            'J (%)',
            '2J (%)',
            '3J (%)',
            '4J (%)',
            '5J (%)',
            // 'Blandos (%)',
            // 'Machucones (%)',
            // 'Daño Pájaros (%)',
            // 'Partiduras/Suturas (%)',
            // 'Pudriciones (%)',
        ];

    }





      /**
    * @var CerezasPreSifDetalle $CerezasPreSifDetalle
    */


    public function map($CerezasPreSifDetalle): array
    {

        return [
            // $CerezasPreSifDetalle->hora,
            $CerezasPreSifDetalle->proceso,
            'CEREZAS',
            $CerezasPreSifDetalle->variedad,
            $CerezasPreSifDetalle->exportador,
            $CerezasPreSifDetalle->productor,
            $CerezasPreSifDetalle->csg,
            $CerezasPreSifDetalle->lote,
            $CerezasPreSifDetalle->exportable,
            $CerezasPreSifDetalle->rojo_claro+$CerezasPreSifDetalle->rojo,
            $CerezasPreSifDetalle->rojo_caoba+$CerezasPreSifDetalle->caoba,
            $CerezasPreSifDetalle->regina+$CerezasPreSifDetalle->caoba_oscuro,
            $CerezasPreSifDetalle->precalibre,
            $CerezasPreSifDetalle->cal_l,
            $CerezasPreSifDetalle->cal_xl,
            $CerezasPreSifDetalle->cal_j,
            $CerezasPreSifDetalle->cal_2j,
            $CerezasPreSifDetalle->cal_3j,
            $CerezasPreSifDetalle->cal_4j,
            $CerezasPreSifDetalle->cal_5j,
            // $CerezasPreSifDetalle->frutos_blandos,
            // $CerezasPreSifDetalle->machucones,
            // $CerezasPreSifDetalle->dano_pajaros,
            // $CerezasPreSifDetalle->partidura_sturas,
            // $CerezasPreSifDetalle->pudriciones,
        ];

    }











}
