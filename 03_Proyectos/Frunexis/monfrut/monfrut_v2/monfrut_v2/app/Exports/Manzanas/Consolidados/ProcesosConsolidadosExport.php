<?php

namespace App\Exports\Manzanas\Consolidados;

use App\Models\Manzana\Procesos\ManzanaProcesoMuestra;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithChunkReading;



class ProcesosConsolidadosExport implements FromCollection,  WithMapping,  WithHeadings, ShouldAutoSize, WithChunkReading
{
    /**
    * @return \Illuminate\Support\Collection
    */


    private $fromDate                   = null;
    private $toDate                     = null;
    private $RequestExportadoras        = null;
    private $RequestEspecies            = null;
    private $RequestProductores         = null;
    private $RequestCsg                 = null;
    private $RequestVariedades          = null;
    private $RequestProcesos            = null;
    private $RequestCodigo              = null;



    public function __construct($fromDate, $toDate, $RequestExportadoras, $RequestEspecies, $RequestProductores, $RequestCsg, $RequestVariedades, $RequestProcesos, $RequestCodigo)
    {
        $this->fromDate                    = $fromDate;
        $this->toDate                      = $toDate;
        $this->RequestExportadoras         = $RequestExportadoras;
        $this->RequestEspecies             = $RequestEspecies;
        $this->RequestProductores          = $RequestProductores;
        $this->RequestCsg                  = $RequestCsg;
        $this->RequestVariedades           = $RequestVariedades;
        $this->RequestProcesos             = $RequestProcesos;
        $this->RequestCodigo               = $RequestCodigo;

    }



    public function collection()
    {


        //Procesos
        return ManzanaProcesoMuestra::whereBetween('fecha_proceso', [$this->fromDate, $this->toDate])
            ->where('exportadora_id', $this->RequestExportadoras)
            ->where('especie_id', $this->RequestEspecies)
            ->Exportadoras($this->RequestExportadoras)
            ->Productores($this->RequestProductores)
            ->Csg($this->RequestCsg)
            ->Variedad($this->RequestVariedades)
            ->Proceso($this->RequestProcesos)
            ->Codigo($this->RequestCodigo)
            ->orderBy('id', 'Desc')
            ->get();



    }






    public function headings(): array
    {
        return [
            'N° Proceso',
            'Calidad',
            'Condición',
            'Código',
            'Exportadora',
            'Productor',
            'Temporada',
            'Especie',
            'Variedad',
            'Fecha Proceso',
            'Planta',

            'Lote',
            'Hora',
            'Calibre',
            'N° Frutos',
            'Nota Apert.',
            'Nota Emb.',
            'Embalaje',
            'Etiqueta',
            'Categoría',
            'T°',
            'Peso (Grs)',
            'N° Salida',
            'N° PLU',

            //Calidad-->
            'Sin PLU (%)',
            'Con PLU (%)',

            'Coloración Blanca (%)',
            'Coloración Rojiza (%)',
            'Corcho (%)',
            'Daño Por Granizo (%)',
            'Daño Por Helada (%)',
            'Falta De Color De Cubrimiento (%)',
            'Deformes (%)',
            'Golpe De Sol (Leve / Severo) (%)',
            'Infiltración (%)',
            'Manchas (%)',
            'Bajo Calibre (%)',
            'Sobre Calibre (%)',
            'Ramaleo (%)',
            'Roce (%)',
            'Russet Peduncular (%)',
            'Russet Superficial (%)',
            'Venturia (%)',
            'Cruce Categoría (%)',
            'Otros Calidad (%)',
            'Sum. Calidad (%)',
            'Nota Calidad (%)',

            //Condición-->
            'Bitter Pit (%)',
            'Chanchito Blanco (%)',
            'Corazón Acuoso (%)',
            'Corazón Mohoso (%)',
            'Daño De Polilla (%)',
            'Desgarro Peduncular (%)',
            'Deshidratación De Fruto (%)',
            'Escaldado Superficial (%)',
            'Escama De San Jose (%)',
            'Grietas Cheking (%)',
            'Grietas Cracking (%)',
            'Grietas Flecking (%)',
            'Herida Peduncular (%)',
            'Herida Abierta (%)',
            'Herida Cicatrizada (%)',
            'Machucón (%)',
            'Lenticelosis (%)',
            'Pardeamiento Interno (%)',
            'Partidura Peduncular (%)',
            'Pudriciones (%)',
            'Pulgón Lanígero (%)',
            'Quemadura De Sol (%)',
            'Residuos Quimicos (%)',
            'Sobremadurez (%)',
            'Daño Por Tijera (%)',
            'Partidura Calicinal (%)',
            'Otros Condicion (%)',
            'Sum. Condición (%)',
            'Nota Condición (%)',


            //Índices-->
            'BRIX (%)',
            'PSI MÍN',
            'PSI MÁX',
            'Observaciones',

        ];

    }




    /**
    * @var ManzanaProcesoMuestra $item
    */





    public function map($item): array
    {

        //PLU
        if($item->Embalaje->posee_plu == 'SI' || $item->sin_plu_porcent != NULL){
            $SinPLU = $item->sin_plu_porcent;
        } else {
            $SinPLU = 'N/A';
        }

        if($item->Embalaje->posee_plu == 'SI' || $item->con_plu_porcent != NULL){
            $ConPLU = $item->con_plu_porcent;
        } else {
            $ConPLU = 'N/A';
        }

        return [
            $item->proceso,
            $item->nota_calidad,
            $item->nota_condicion,
            $item->codigo,
            $item->exportadora,
            $item->productor,
            $item->temporada,
            $item->especie,
            $item->variedad,
            $item->fecha_proceso->format('d-m-Y'),
            $item->planta,

            $item->lote,
            $item->hora,
            $item->calibre,
            $item->numero_frutos,
            $item->nota_apertura,
            $item->nota_embalaje,
            $item->embalaje,
            $item->etiqueta,
            $item->categoria,
            $item->temperatura,
            $item->peso_neto,
            $item->numero_salida,
            $item->Embalaje->numero_plu,

            //Calidad-->
            $SinPLU,
            $ConPLU,
            $item->coloracion_blanca_porcent,
            $item->coloracion_rojiza_porcent,
            $item->corcho_porcent,
            $item->dano_granizo_porcent,
            $item->dano_helada_porcent,
            $item->falta_color_porcent,
            $item->deformes_porcent,
            $item->golpe_sol_porcent,
            $item->infiltracion_porcent,
            $item->manchas_porcent,
            $item->bajo_calibre_porcent,
            $item->sobre_calibre_porcent,
            $item->ramaleo_porcent,
            $item->roce_porcent,
            $item->russet_peduncular_porcent,
            $item->russet_superficial_porcent,
            $item->venturia_porcent,
            $item->cruce_categoria_porcent,
            $item->otros_calidad_porcent,
            $item->sum_calidad_porcent,
            $item->nota_calidad,

            //Condición-->
            $item->bitter_pit_porcent,
            $item->chanchito_blanco_porcent,
            $item->corazon_acuoso_porcent,
            $item->corazon_mohoso_porcent,
            $item->dano_polilla_porcent,
            $item->desgarro_peduncular_porcent,
            $item->deshidratacion_fruto_porcent,
            $item->escaldado_superficial_porcent,
            $item->escama_san_jose_porcent,
            $item->grietas_checking_porcent,
            $item->grietas_cracking_porcent,
            $item->grietas_flecking_porcent,
            $item->herida_peduncular_porcent,
            $item->herida_abierta_porcent,
            $item->herida_cicatrizada_porcent,
            $item->machucon_porcent,
            $item->lenticelosis_porcent,
            $item->pardeamiento_interno_porcent,
            $item->partidura_peduncular_porcent,
            $item->pudriciones_porcent,
            $item->pulgon_lanigero_porcent,
            $item->quemadura_sol_porcent,
            $item->residuos_quimicos_porcent,
            $item->sobremadurez_porcent,
            $item->dano_tijera_porcent,
            $item->partidura_calicinal_porcent,
            $item->otros_condicion_porcent,
            $item->sum_condicion_porcent,
            $item->nota_condicion,

            //Índices-->
            $item->brix,
            $item->psi_min,
            $item->psi_max,
            $item->observaciones,

        ];

    }



    public function chunkSize(): int
    {
        return 1000;
    }




}
