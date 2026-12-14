<?php

namespace App\Http\Controllers\Nueces\Ensacado;

use App\Http\Controllers\Controller;
use App\Models\Nueces\Ensacado\NuecesEnsacado;
use App\Models\Nueces\Ensacado\NuecesEnsacadoAnalisisSemilla;
use App\Models\Nueces\Ensacado\NuecesEnsacadoDescarte;
use App\Models\Nueces\Ensacado\NuecesEnsacadoDescarteImagen;
use App\Models\Nueces\Ensacado\NuecesEnsacadoEmbalaje;
use App\Models\Nueces\Ensacado\NuecesEnsacadoImagen;
use App\Models\Nueces\Ensacado\NuecesEnsacadoMuestra;
use App\Models\Nueces\Ensacado\NuecesEnsacadoPesosEnvases;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class NuecesInformeController extends Controller
{




    //INFORME WEB
    public function InformeWeb($url, $muestra)
    {

        $procesos           = NuecesEnsacado::where('url', $url)->first();
        $embalajeSelect     = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajes          = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->get();

        $muestras           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $imagenes           = NuecesEnsacadoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenesCount      = NuecesEnsacadoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();





         //ANALISIS DE SEMILLAS
         $analisisSemillasGet      = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
         $analisisSemillasCount    = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();


         $resumenAnalisisSemilla   = DB::table('nueces_ensacados_analisis_semilla')->where('proceso_id', $procesos->id)
             ->where('embalaje_id', $embalajeSelect->id)
             ->select([
                 DB::raw("SUM(`peso_muestra`) AS `sum_peso_muestra`"),
                 DB::raw("SUM(`peso_cascara`) AS `sum_peso_cascara`"),
                 DB::raw("SUM(`peso_semilla`) AS `sum_peso_semilla`"),
                 DB::raw("SUM(`peso_merma`) AS `sum_peso_merma`"),
                 DB::raw("SUM(`peso_total`) AS `sum_peso_total`"),
                 DB::raw("SUM(`numero_frutos`) AS `sum_numero_frutos`"),
                 //COLORES
                 DB::raw("SUM(`extra_light`) AS `sum_extra_light`"),
                 DB::raw("SUM(`light`) AS `sum_light`"),
                 DB::raw("SUM(`light_ambar`) AS `sum_light_ambar`"),
                 DB::raw("SUM(`ambar`) AS `sum_ambar`"),
                 DB::raw("SUM(`amarillas`) AS `sum_amarillas`"),
                 DB::raw("SUM(`total_colores`) AS `sum_total_colores`"),
             ])
             ->get();


          $datosRendimiento   = [];
          $datosColores       = [];
          $datosCalibres      = [];

         foreach ($resumenAnalisisSemilla as $item) {

             $muestra = $item->sum_peso_muestra ?: 1; // evita división por cero

             $datosRendimiento[] = [
                 'name' => '<span style="font-size:14px"><b>Cáscara</b></span>',
                 'y' => round($item->sum_peso_cascara * 100 / $muestra, 1),
                 'color' => '#28666e'
             ];
             $datosRendimiento[] = [
                 'name' => '<span style="font-size:14px"><b>Pepa</b></span>',
                 'y' => round($item->sum_peso_semilla * 100 / $muestra, 1),
                 'color' => '#28666e'
             ];
             $datosRendimiento[] = [
                 'name' => '<span style="font-size:14px"><b>Merma</b></span>',
                 'y' => round($item->sum_peso_merma * 100 / $muestra, 1),
                 'color' => '#28666e'
             ];



             //COLORES
             $semillaTotal = $item->sum_numero_frutos ?: 1; // para evitar división por cero

             $datosColores[] = [
                 'name' => 'Extra Light',
                 'y' => round($item->sum_extra_light * 100 / $semillaTotal, 1),
                 'color' => '#FFF2CC'
             ];
             $datosColores[] = [
                 'name' => 'Light',
                 'y' => round($item->sum_light * 100 / $semillaTotal, 1),
                 'color' => '#FFD966'
             ];
             $datosColores[] = [
                 'name' => 'Light Ámbar',
                 'y' => round($item->sum_light_ambar * 100 / $semillaTotal, 1),
                 'color' => '#BF8F00'
             ];
             $datosColores[] = [
                 'name' => 'Ámbar',
                 'y' => round($item->sum_ambar * 100 / $semillaTotal, 1),
                 'color' => '#806000'
             ];
             $datosColores[] = [
                 'name' => 'Amarillas',
                 'y' => round($item->sum_amarillas * 100 / $semillaTotal, 1),
                 'color' => '#FFE900'
             ];


         }







        //Grafico de Notas
        $MuestrasCount      = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        //Calidad
        $ACalidad           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_muestra', 'A')->count();
        $BCalidad           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_muestra', 'B')->count();
        $CCalidad           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_muestra', 'C')->count();


        if($MuestrasCount > 0){

            $PorACalidad       = $ACalidad*100/$MuestrasCount;
            $PorBCalidad       = $BCalidad*100/$MuestrasCount;
            $PorCCalidad       = $CCalidad*100/$MuestrasCount;

        } else{

            $PorACalidad       = 0;
            $PorBCalidad       = 0;
            $PorCCalidad       = 0;

        }





        //NOTA FINAL REPORTE
       //Defectos
       $CascoAbierto                    = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('casco_abierto_porcent');
       $NuezQuebrada                    = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('nuez_quebrada_porcent');
       $NuezTrizada                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('nuez_trizada_porcent');
       $NuezPartida                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('nuez_partida_porcent');
       $ManchaLeve                      = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_leve_porcent');
       $ManchaSevera                    = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_severa_porcent');
       $PelonAdherido                   = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pelon_adherido_porcent');
       $CascaraImperfecta               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cascara_imperfecta_porcent');
       $ManchaHumedad                   = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_humedad_porcent');
       $Hongos                          = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('hongos_porcent');
       $ManchaDoradaLeve                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_dorada_leve_porcent');
       $ManchaDoradaSevera              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_dorada_severa_porcent');
       $SobreCalibre                    = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
       $BajoCalibre                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
       $OtrosDefectos                   = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_defectos_porcent');
       $SumDefectos                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_defectos');






       $DefectsChunk = collect(
        [
            //Condition
            'Casco Abierto'         => $CascoAbierto,
            'Nuez Quebrada'         => $NuezQuebrada,
            'Nuez Trizada'          => $NuezTrizada,
            'Nuez Partida'          => $NuezPartida,
            'Mancha Leve'           => $ManchaLeve,
            'Mancha Severa'         => $ManchaSevera,
            'Pelón Adherido'        => $PelonAdherido,
            'Cascara Imperfecta'    => $CascaraImperfecta,
            'Mancha Humedad'        => $ManchaHumedad,
            'Hongos'                => $Hongos,
            'Mancha Dorada Leve'    => $ManchaDoradaLeve,
            'Mancha Dorada Severa'  => $ManchaDoradaSevera,
            'Sobre Calibre'         => $SobreCalibre,
            'Bajo Calibre'          => $BajoCalibre,
            'Otros Defectos'        => $OtrosDefectos,

        ]
        );


        $nombreInglesDefectos = collect(
            [
                'Casco Abierto'              => 'Open shell',
                'Nuez Quebrada'              => 'Broken walnut',
                'Nuez Trizada'               => 'Cracked walnut',
                'Nuez Partida'               => 'Split walnut',
                'Mancha Leve'                => 'Slight stains',
                'Mancha Severa'              => 'Serius stains',
                'Pelón Adherido'             => 'Adhering hull presence',
                'Cascara Imperfecta'         => 'Imperfect shell',
                'Mancha Humedad'             => 'Moisture Stain',
                'Hongos'                     => 'Mold',
                'Mancha Dorada Leve'         => 'Slight stain golden',
                'Mancha Dorada Severa'       => 'Serius stain golden',
                'Sobre Calibre'              => 'Oversize',
                'Bajo Calibre'               => 'Undersize',
                'Otros Defectos'             => 'Other defects',

            ]
        );



        $DefectsCriticalPoints   = $DefectsChunk->sortDesc()->take(6);
        $AllDefectos             = $DefectsChunk->sortDesc()->all();


        //Suma Defectos
        $SumaDefectos = $CascoAbierto+$NuezQuebrada+$NuezTrizada+$NuezPartida+$ManchaLeve+$ManchaSevera+$PelonAdherido+$CascaraImperfecta+$ManchaHumedad+$Hongos+
        $ManchaDoradaLeve+$ManchaDoradaSevera+$SobreCalibre+$BajoCalibre+$OtrosDefectos;





        $pesosEnvases       = NuecesEnsacadoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $pesosEnvasesCount  = NuecesEnsacadoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        //GRAFICO PESOS
        $pesosAceptacion    = NuecesEnsacadoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');

        if($pesosEnvasesCount > 0){

        if($pesosAceptacion == 0){
            $pesosRechazos      = 100;
        } else {
            $pesosRechazos      = 100-$pesosAceptacion;
        }

        } else {
            $pesosRechazos      = 0;
        }





             //***********DEFECTOS SEMILLAS************* */
               //% Defectos
               $DanoInsectos               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
               $HongoActivo                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('hongo_activo_porcent');
               $HongoInactivo              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('hongo_inactivo_porcent');
               $ResecasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('resecas_leves_porcent');
               $ResecasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('resecas_graves_porcent');
               $Vanas                      = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('vanas_porcent');
               $ManchasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_leves_semilla_porcent');
               $ManchasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_graves_porcent');
               $ManchaNaranja              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_naranja_porcent');
               $Rancidez                   = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('rancidez_porcent');
               $MembranaAdherida           = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('membrana_adherida_porcent');
               $SumDefectos                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('total_defectos_porcent');









                $DefectsChunkSemillas = collect(
                    [
                        //Defectos
                        'Daño de Insectos'      => $DanoInsectos,
                        'Hongo Activo'          => $HongoActivo,
                        'Hongo Inactivo'        => $HongoInactivo,
                        'Resecas Leves'         => $ResecasLeves,
                        'Resecas Graves'        => $ResecasGraves,
                        'Vanas'                 => $Vanas,
                        'Manchas Leves'         => $ManchasLeves,
                        'Manchas Graves'        => $ManchasGraves,
                        'Mancha Naranja'        => $ManchaNaranja,
                        'Rancidez'              => $Rancidez,
                        'Membrana Adherida'     => $MembranaAdherida,
                    ]
                );


                $nombreInglesDefectosSemillas = collect(
                    [
                        //Defectos
                        'Daño de Insectos'      => 'Insect Damage',
                        'Hongo Activo'          => 'Active Fungus',
                        'Hongo Inactivo'        => 'Inactive Fungus',
                        'Resecas Leves'         => 'Mild Dry Skin',
                        'Resecas Graves'        => 'Severe Dry Skin',
                        'Vanas'                 => 'Vanas',
                        'Manchas Leves'         => 'Light Stains',
                        'Manchas Graves'        => 'Serious Stains',
                        'Mancha Naranja'        => 'Orange Spot',
                        'Rancidez'              => 'Rancidity',
                        'Membrana Adherida'     => 'Adhered Membrane',

                    ]
                );




                $AllDefectosSemillas             = $DefectsChunkSemillas->sortDesc()->all();
                $DefectsCriticalPointsSemillas   = $DefectsChunkSemillas->sortDesc()->take(6);

                $SumaDefectosSemillas            = $DanoInsectos+$HongoActivo+$HongoInactivo+$ResecasLeves+$ResecasGraves+$Vanas+$ManchasLeves+
                $ManchasGraves+$ManchaNaranja+$Rancidez+$MembranaAdherida;






        return view('Nueces.Ensacado.Informes.InformeWeb')
            ->with('procesos', $procesos)
            ->with('embalajeSelect', $embalajeSelect)
            ->with('embalajes', $embalajes)
            ->with('muestras', $muestras)
            //Porcentajes Notas Calidad
            ->with('PorACalidad', $PorACalidad)
            ->with('PorBCalidad', $PorBCalidad)
            ->with('PorCCalidad', $PorCCalidad)
            //Puntos Criticos
            ->with('DefectsCriticalPoints', $DefectsCriticalPoints)
            ->with('AllDefectos', $AllDefectos)
            ->with('SumaDefectos', $SumaDefectos)
            ->with('nombreInglesDefectos', $nombreInglesDefectos)
            //Imágenes
            ->with('imagenes', $imagenes)
            ->with('imagenesCount', $imagenesCount)
            //Pesos Envases
            ->with('pesosAceptacion', $pesosAceptacion)
            ->with('pesosRechazos', $pesosRechazos)
            ->with('pesosEnvases', $pesosEnvases)
            ->with('pesosEnvasesCount', $pesosEnvasesCount)
             //ANALISIS SEMILLAS
            ->with('analisisSemillasGet', $analisisSemillasGet)
            ->with('analisisSemillasCount', $analisisSemillasCount)
            ->with('resumenAnalisisSemilla', $resumenAnalisisSemilla)
            ->with('datosRendimiento', $datosRendimiento)
            ->with('datosColores', $datosColores)
            ->with('AllDefectosSemillas', $AllDefectosSemillas)
            ->with('DefectsCriticalPointsSemillas', $DefectsCriticalPointsSemillas)
            ->with('SumaDefectosSemillas', $SumaDefectosSemillas)
            ->with('nombreInglesDefectosSemillas', $nombreInglesDefectosSemillas);



    }










    //INFORME DESCARTE
    public function InformeDescarte($url)
    {


        $procesos           = NuecesEnsacado::where('url', $url)->first();
        $embalajes          = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->get();
        $muestras           = NuecesEnsacadoDescarte::where('proceso_id', $procesos->id)->get();
        $imagenes           = NuecesEnsacadoDescarteImagen::where('proceso_id', $procesos->id)->get();
        $imagenesCount      = NuecesEnsacadoDescarteImagen::where('proceso_id', $procesos->id)->count();

        $promExport = NuecesEnsacadoDescarte::groupBy('tipo_descarte', 'proceso_id')
        ->where('proceso_id', $procesos->id)
        ->select([
            DB::raw("AVG(`exportable_porcent`) AS `total_exportable_porcent`"),
            'tipo_descarte', 'proceso_id'
        ])
        ->orderBy('tipo_descarte')
        ->get();





        return view('Nueces.Ensacado.Informes.InformeDescarte')
            ->with('procesos', $procesos)
            ->with('embalajes', $embalajes)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenesCount', $imagenesCount)
            ->with('promExport', $promExport);


    }





    //INFORME PDF
    public function PDFInforme($url, $muestra)
    {

        $fecha              = Carbon::now();


        $procesos           = NuecesEnsacado::where('url', $url)->first();
        $embalajeSelect     = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajes          = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->get();

        $muestras           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $imagenes           = NuecesEnsacadoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenesCount      = NuecesEnsacadoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();







        //ANALISIS DE SEMILLAS
        $analisisSemillasGet      = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $analisisSemillasCount    = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();


        $resumenAnalisisSemilla   = DB::table('nueces_ensacados_analisis_semilla')->where('proceso_id', $procesos->id)
            ->where('embalaje_id', $embalajeSelect->id)
            ->select([
                DB::raw("SUM(`peso_muestra`) AS `sum_peso_muestra`"),
                DB::raw("SUM(`peso_cascara`) AS `sum_peso_cascara`"),
                DB::raw("SUM(`peso_semilla`) AS `sum_peso_semilla`"),
                DB::raw("SUM(`peso_merma`) AS `sum_peso_merma`"),
                DB::raw("SUM(`peso_total`) AS `sum_peso_total`"),
                DB::raw("SUM(`numero_frutos`) AS `sum_numero_frutos`"),
                //COLORES
                DB::raw("SUM(`extra_light`) AS `sum_extra_light`"),
                DB::raw("SUM(`light`) AS `sum_light`"),
                DB::raw("SUM(`light_ambar`) AS `sum_light_ambar`"),
                DB::raw("SUM(`ambar`) AS `sum_ambar`"),
                DB::raw("SUM(`amarillas`) AS `sum_amarillas`"),
                DB::raw("SUM(`total_colores`) AS `sum_total_colores`"),
            ])
            ->get();


        $datosRendimiento   = [];
        $datosColores       = [];
        $datosCalibres      = [];

        foreach ($resumenAnalisisSemilla as $item) {

            $muestra = $item->sum_peso_muestra ?: 1; // evita división por cero

            $datosRendimiento[] = [
                'name' => 'Cáscara',
                'y' => round($item->sum_peso_cascara * 100 / $muestra, 1),
                'color' => '#28666e'
            ];
            $datosRendimiento[] = [
                'name' => 'Semilla',
                'y' => round($item->sum_peso_semilla * 100 / $muestra, 1),
                'color' => '#28666e'
            ];
            $datosRendimiento[] = [
                'name' => 'Merma',
                'y' => round($item->sum_peso_merma * 100 / $muestra, 1),
                'color' => '#28666e'
            ];

            $labels = array_column($datosRendimiento, 'name');
            $data = array_column($datosRendimiento, 'y');
            $colors = array_column($datosRendimiento, 'color');


            $chartDataRendimientos = json_encode([
                'type' => 'bar',
                'data' => [
                    'labels' => $labels,
                    'datasets' => [
                        [
                            'label' => 'Rendimientos (%)',
                            'data' => $data,
                            'backgroundColor' => 'rgba(65, 127, 135)',
                            'borderWidth' => 1,
                        ]
                    ],
                ],
            ]);

            // URL de QuickChart para generar el gráfico
            $quickChartUrlRendimientos = 'https://quickchart.io/chart?c=' . urlencode($chartDataRendimientos);








            //COLORES
            $semillaTotal = $item->sum_numero_frutos ?: 1; // para evitar división por cero

            $datosColores[] = [
                'name' => 'Extra Light',
                'y' => round($item->sum_extra_light * 100 / $semillaTotal, 1),
                'color' => 'rgb(255, 242, 204)'
            ];
            $datosColores[] = [
                'name' => 'Light',
                'y' => round($item->sum_light * 100 / $semillaTotal, 1),
                'color' => 'rgb(255, 217, 102)'
            ];
            $datosColores[] = [
                'name' => 'Light Ámbar',
                'y' => round($item->sum_light_ambar * 100 / $semillaTotal, 1),
                'color' => 'rgb(191, 143, 0)'
            ];
            $datosColores[] = [
                'name' => 'Ámbar',
                'y' => round($item->sum_ambar * 100 / $semillaTotal, 1),
                'color' => 'rgb(128, 96, 0)'
            ];
            $datosColores[] = [
                'name' => 'Amarillas',
                'y' => round($item->sum_amarillas * 100 / $semillaTotal, 1),
                'color' => 'rgb(255, 233, 0)'
            ];


            $labelsColor = array_column($datosColores, 'name');
            $dataColor = array_column($datosColores, 'y');
            $colorsColor = array_column($datosColores, 'color');


            $chartDataColores = json_encode([
                'type' => 'bar',
                'data' => [
                    'labels' => $labelsColor,
                    'datasets' => [
                        [
                            'label' => 'Colores (%)',
                            'data' => $dataColor,
                            'backgroundColor' => $colorsColor,
                            'borderWidth' => 1,
                        ]
                    ],
                ],
            ]);

            // URL de QuickChart para generar el gráfico
            $quickChartUrlColores = 'https://quickchart.io/chart?c=' . urlencode($chartDataColores);



        }







         //***********DEFECTOS SEMILLAS************* */
        //% Defectos
        $DanoInsectos               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
        $HongoActivo                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('hongo_activo_porcent');
        $HongoInactivo              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('hongo_inactivo_porcent');
        $ResecasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('resecas_leves_porcent');
        $ResecasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('resecas_graves_porcent');
        $Vanas                      = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('vanas_porcent');
        $ManchasLeves               = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_leves_semilla_porcent');
        $ManchasGraves              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_graves_porcent');
        $ManchaNaranja              = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_naranja_porcent');
        $Rancidez                   = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('rancidez_porcent');
        $MembranaAdherida           = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('membrana_adherida_porcent');
        $SumDefectos                = NuecesEnsacadoAnalisisSemilla::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('total_defectos_porcent');









        $DefectsChunkSemillas = collect(
            [
                //Defectos
                'Daño de Insectos'      => $DanoInsectos,
                'Hongo Activo'          => $HongoActivo,
                'Hongo Inactivo'        => $HongoInactivo,
                'Resecas Leves'         => $ResecasLeves,
                'Resecas Graves'        => $ResecasGraves,
                'Vanas'                 => $Vanas,
                'Manchas Leves'         => $ManchasLeves,
                'Manchas Graves'        => $ManchasGraves,
                'Mancha Naranja'        => $ManchaNaranja,
                'Rancidez'              => $Rancidez,
                'Membrana Adherida'     => $MembranaAdherida,
            ]
        );


        $nombreInglesDefectosSemillas = collect(
            [
                //Defectos
                'Daño de Insectos'      => 'Insect Damage',
                'Hongo Activo'          => 'Active Fungus',
                'Hongo Inactivo'        => 'Inactive Fungus',
                'Resecas Leves'         => 'Mild Dry Skin',
                'Resecas Graves'        => 'Severe Dry Skin',
                'Vanas'                 => 'Vanas',
                'Manchas Leves'         => 'Light Stains',
                'Manchas Graves'        => 'Serious Stains',
                'Mancha Naranja'        => 'Orange Spot',
                'Rancidez'              => 'Rancidity',
                'Membrana Adherida'     => 'Adhered Membrane',

            ]
        );




        $AllDefectosSemillas             = $DefectsChunkSemillas->sortDesc()->all();
        $DefectsCriticalPointsSemillas   = $DefectsChunkSemillas->sortDesc()->take(4);

        $SumaDefectosSemillas            = $DanoInsectos+$HongoActivo+$HongoInactivo+$ResecasLeves+$ResecasGraves+$Vanas+$ManchasLeves+
        $ManchasGraves+$ManchaNaranja+$Rancidez+$MembranaAdherida;








        //Grafico de Notas
        $MuestrasCount      = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        //Calidad
        $ACalidad           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_muestra', 'A')->count();
        $BCalidad           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_muestra', 'B')->count();
        $CCalidad           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_muestra', 'C')->count();


        if($MuestrasCount > 0){

            $PorACalidad       = $ACalidad*100/$MuestrasCount;
            $PorBCalidad       = $BCalidad*100/$MuestrasCount;
            $PorCCalidad       = $CCalidad*100/$MuestrasCount;

        } else{

            $PorACalidad       = 0;
            $PorBCalidad       = 0;
            $PorCCalidad       = 0;

        }





        //NOTA FINAL REPORTE
       //Defectos
       $CascoAbierto                    = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('casco_abierto_porcent');
       $NuezQuebrada                    = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('nuez_quebrada_porcent');
       $NuezTrizada                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('nuez_trizada_porcent');
       $NuezPartida                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('nuez_partida_porcent');
       $ManchaLeve                      = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_leve_porcent');
       $ManchaSevera                    = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_severa_porcent');
       $PelonAdherido                   = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pelon_adherido_porcent');
       $CascaraImperfecta               = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cascara_imperfecta_porcent');
       $ManchaHumedad                   = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_humedad_porcent');
       $Hongos                          = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('hongos_porcent');
       $ManchaDoradaLeve                = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_dorada_leve_porcent');
       $ManchaDoradaSevera              = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('mancha_dorada_severa_porcent');
       $SobreCalibre                    = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
       $BajoCalibre                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
       $OtrosDefectos                   = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_defectos_porcent');
       $SumDefectos                     = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_defectos');






       $DefectsChunk = collect(
        [
            //Condition
            'Casco Abierto'         => $CascoAbierto,
            'Nuez Quebrada'         => $NuezQuebrada,
            'Nuez Trizada'          => $NuezTrizada,
            'Nuez Partida'          => $NuezPartida,
            'Mancha Leve'           => $ManchaLeve,
            'Mancha Severa'         => $ManchaSevera,
            'Pelón Adherido'        => $PelonAdherido,
            'Cascara Imperfecta'    => $CascaraImperfecta,
            'Mancha Humedad'        => $ManchaHumedad,
            'Hongos'                => $Hongos,
            'Mancha Dorada Leve'    => $ManchaDoradaLeve,
            'Mancha Dorada Severa'  => $ManchaDoradaSevera,
            'Sobre Calibre'         => $SobreCalibre,
            'Bajo Calibre'          => $BajoCalibre,
            'Otros Defectos'        => $OtrosDefectos,

        ]
        );


        $nombreInglesDefectos = collect(
            [
                'Casco Abierto'              => 'Open shell',
                'Nuez Quebrada'              => 'Broken walnut',
                'Nuez Trizada'               => 'Cracked walnut',
                'Nuez Partida'               => 'Split walnut',
                'Mancha Leve'                => 'Slight stains',
                'Mancha Severa'              => 'Serius stains',
                'Pelón Adherido'             => 'Adhering hull presence',
                'Cascara Imperfecta'         => 'Imperfect shell',
                'Mancha Humedad'             => 'Moisture Stain',
                'Hongos'                     => 'Mold',
                'Mancha Dorada Leve'         => 'Slight stain golden',
                'Mancha Dorada Severa'       => 'Serius stain golden',
                'Sobre Calibre'              => 'Oversize',
                'Bajo Calibre'               => 'Undersize',
                'Otros Defectos'             => 'Other defects',

            ]
        );






        $DefectsCriticalPoints   = $DefectsChunk->sortDesc()->take(4);
        $AllDefectos             = $DefectsChunk->sortDesc()->all();






             $pdf = PDF::loadView('Nueces.Ensacado.Informes.PDFInforme',
             compact(
                'fecha',
                'procesos',
                'embalajeSelect',
                'embalajes',
                'muestras',
                //Porcentajes Notas Calidad
                'PorACalidad',
                'PorBCalidad',
                'PorCCalidad',
                 //Puntos Criticos
                 'DefectsCriticalPoints',
                 'AllDefectos',
                 'nombreInglesDefectos',
                 //Imágenes
                 'imagenes',
                 'imagenesCount',
                  //ANALISIS SEMILLAS
                'analisisSemillasGet',
                'analisisSemillasCount',
                'resumenAnalisisSemilla',
                'datosRendimiento',
                'datosColores',
                'AllDefectosSemillas',
                'DefectsCriticalPointsSemillas',
                'SumaDefectosSemillas',
                'nombreInglesDefectosSemillas',
                //GRAFICAS QUICKCHART
                'quickChartUrlRendimientos',
                'quickChartUrlColores',
                ));

             $pdf->set_option('isRemoteEnabled', true);
             $pdf->set_option('defaultFont', 'sans-serif');
            //  $pdf->setPaper('LETTER', 'landscape');


            return $pdf->stream('Informe de Procesos'.' '.$procesos->Especie->nombre.'.pdf');



    }











}
