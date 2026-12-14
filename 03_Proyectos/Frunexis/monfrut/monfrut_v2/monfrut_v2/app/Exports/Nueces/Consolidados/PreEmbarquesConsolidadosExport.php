<?php

namespace App\Exports\Nueces\Consolidados;

use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;




class PreEmbarquesConsolidadosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestExportadoras        = null;
    private $RequestVariedades          = null;
    private $RequestContenedores        = null;
    private $RequestNaves               = null;




    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestVariedades, $RequestContenedores, $RequestNaves)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestContenedores         = $RequestContenedores;
        $this->RequestNaves                = $RequestNaves;


    }



    public function collection()
    {


        return NuecesPreEmbarqueMuestra::whereBetween('fecha', [$this->fromDate, $this->toDate])
            ->Exportadoras($this->RequestExportadoras)
            ->Variedades($this->RequestVariedades)
            ->Contenedores($this->RequestContenedores)
            ->Naves($this->RequestNaves)
            ->orderBy('id', 'Desc')
            ->get();


    }









    public function headings(): array
    {
        return [
            'Inspection Date',
            'Exporter',
            'Order',
            'Specie',
            'Variety',
            'Container',
            'Dispatch Date',
            'Vessel',
            'Storage',

            //EXTERNOS-->
            'Open shell (%)',
            'Broken walnut (%)',
            'Cracked walnut (%)',
            'Split walnut (%)',
            'Adhering hull presence (%)',
            'Slight stains (%)',
            'Serius stains (%)',
            'Imperfect shell (%)',
            'Slight stain golden (%)',
            'Serius stain golden (%)',
            'Other defects (%)',
            'Healthy shell (%)',
            'Total External',
            'Score External',


            //NTERNOS-->
            'Insects damage (%)',
            'Active fungus (%)',
            'Inactive fungus (%)',
            'Slight shriveling (%)',
            'Slight shriveling (%)',
            'Slight stains (%)',
            'Serius stains (%)',
            'Empty nuts (%)',
            'Orange spot (%)',
            'Rancidity (%)',
            'attached membrane (%)',
            'Other defects (%)',
            'Healthy seed (%)',
            'Total Internal (%)',
            'Score Internal',

            //Calibres-->
            'Pre Caliber (%)',
            'Size < 26 (%)',
            'Size 26-28 (%)',
            'Size 28-30 (%)',
            'Size 30-32 (%)',
            'Size 32-34 (%)',
            'Size 34-36 (%)',
            'Size > 36 (%)',

            //Colores-->
            'Extra Light (%)',
            'Light (%)',
            'Light Ambar (%)',
            'Ambar (%)',
            'Yellow (%)',

            //Rendimiento-->
            'Cracking Out Yield (%)',
            'Edible Cracking Out Yield (%)',

        ];

    }




    /**
    * @var NuecesPreEmbarqueMuestra $item
    */





    public function map($item): array
    {

        if($item->fecha_despacho != ""){
            $fechaDespacho = $item->fecha_despacho->format('Y-m-d');
        } else {
            $fechaDespacho = "";
        }


        return [
            $item->fecha->format('Y-m-d'),
            $item->exportadora,
            $item->orden,
            $item->especie,
            $item->variedad,
            $item->contenedor,
            $fechaDespacho,
            $item->nave,
            $item->planta,


            //Externos-->
            $item->casco_abierto_externo_porcent,
            $item->nuez_quebrada_externo_porcent,
            $item->nuez_trizada_externo_porcent,
            $item->nuez_partida_externo_porcent,
            $item->pelon_adherido_externo_porcent,
            $item->machas_leves_externo_porcent,
            $item->manchas_graves_externo_porcent,
            $item->cascara_imperfecta_externo_porcent,
            $item->mancha_dorada_leve_externo_porcent,
            $item->mancha_dorada_severo_externo_porcent,
            $item->otros_externo_porcent,
            $item->cascara_sana_externo_porcent,
            $item->total_extrenos_porcent,
            $item->nota_externos,

            //Externos-->
            $item->dano_insectos_interno_porcent,
            $item->hongo_activo_interno_porcent,
            $item->hongo_inactivo_interno_porcent,
            $item->resecas_leves_interno_porcent,
            $item->resecas_graves_interno_porcent,
            $item->manchas_leves_interno_porcent,
            $item->manchas_graves_interno_porcent,
            $item->vanas_interno_porcent,
            $item->mancha_naranja_interno_porcent,
            $item->rancidez_interno_porcent,
            $item->membrana_adherida_interno_porcent,
            $item->otros_interno_porcent,
            $item->semilla_sana_interno_porcent,
            $item->total_internos_porcent,
            $item->nota_internos,

            //Calibres-->
            $item->precalibre_porcent,
            $item->cal_menor_26_porcent,
            $item->cal_26_28_porcent,
            $item->cal_28_30_porcent,
            $item->cal_30_32_porcent,
            $item->cal_32_34_porcent,
            $item->cal_34_36_porcent,
            $item->cal_mayor_36_porcent,

            //Colores-->
            $item->extra_light_porcent,
            $item->light_porcent,
            $item->light_ambar_porcent,
            $item->ambar_porcent,
            $item->amarillas_porcent,

            //Rendimiento-->
            $item->rendimiento_porcent,
            $item->rendimiento_comestible_porcent,

        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }



















}
