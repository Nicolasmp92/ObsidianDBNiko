<?php

namespace App\Http\Controllers\Nueces\PreEmbarques;

use App\Http\Controllers\Controller;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarque;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueImagen;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueMuestra;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;




class NuecesInformePreEmbarquesController extends Controller
{



    public function Informe($url, $muestra, $id)
    {


        $preEmbarques        = NuecesPreEmbarque::find($id);
        $muestraFisrt        = NuecesPreEmbarqueMuestra::find($muestra);
        $muestras            = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->get();
        $imagenes            = NuecesPreEmbarqueImagen::orderBy('id', 'asc')->where('pre_embarque_id', $preEmbarques->id)->where('muestra_id', $muestra)->get();
        $imagenesCount       = NuecesPreEmbarqueImagen::orderBy('id', 'asc')->where('pre_embarque_id', $preEmbarques->id)->where('muestra_id', $muestra)->count();




         //NOTA FINAL REPORTE
        //EXTERNOS
        $Precalibre                 = $muestraFisrt->precalibre_porcent;
        $CascoAbierto               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('casco_abierto_externo_porcent');
        $NuezQuebrada               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('nuez_quebrada_externo_porcent');
        $NuezTrizada                = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('nuez_trizada_externo_porcent');
        $NuezPartida                = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('nuez_partida_externo_porcent');
        $PelonAdherido              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('pelon_adherido_externo_porcent');
        $ManchasLevesExterno        = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('machas_leves_externo_porcent');
        $ManchasGravesExterno       = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('manchas_graves_externo_porcent');
        $CascaraImperfecta          = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('cascara_imperfecta_externo_porcent');
        $ManchaDoradaLeve           = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('mancha_dorada_leve_externo_porcent');
        $ManchaDoradaGrave          = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('mancha_dorada_severo_externo_porcent');
        $OtrosExternos              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('otros_externo_porcent');
        $TotalExternos              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('total_extrenos_porcent');





        //INTERNOS
        $DanoInsectos               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('dano_insectos_interno_porcent');
        $HongoActivo                = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('hongo_activo_interno_porcent');
        $HongoInactivo              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('hongo_inactivo_interno_porcent');
        $ResecasLeves               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('resecas_leves_interno_porcent');
        $ResecasGraves              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('resecas_graves_interno_porcent');
        $ManchasLevesInterno        = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('manchas_leves_interno_porcent');
        $ManchasGravesInterno       = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('manchas_graves_interno_porcent');
        $Vanas                      = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('vanas_interno_porcent');
        $ManchaNaranja              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('mancha_naranja_interno_porcent');
        $Rancidez                   = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('rancidez_interno_porcent');
        $MembranaAdherida           = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('membrana_adherida_interno_porcent');
        $OtrosInterno               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('otros_interno_porcent');
        $TotalInternos              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('total_internos_porcent');



        $ExternosChunk = collect(
            [
            //EXTERNOS
            'Precalibre'                 => $Precalibre,
            'Casco Abierto'              => $CascoAbierto,
            'Nuez Quebrada'              => $NuezQuebrada,
            'Nuez Trizada'               => $NuezTrizada,
            'Nuez Partida'               => $NuezPartida,
            'Pelón Adherido'             => $PelonAdherido,
            'Manchas Leves Externo'      => $ManchasLevesExterno,
            'Manchas Graves Externo'     => $ManchasGravesExterno,
            'Cascara Imperfecta'         => $CascaraImperfecta,
            'Mancha Dorada Leve'         => $ManchaDoradaLeve,
            'Mancha Dorada Grave'        => $ManchaDoradaGrave,
            'Otros Externos'             => $OtrosExternos,
            ]
            );


        $nombreInglesExternos = collect(
                [
                    'Precalibre'                 => 'Undersize',
                    'Casco Abierto'              => 'Open shell',
                    'Nuez Quebrada'              => 'Broken walnut',
                    'Nuez Trizada'               => 'Cracked walnut',
                    'Nuez Partida'               => 'Split walnut',
                    'Pelón Adherido'             => 'Adhering hull presence',
                    'Manchas Leves Externo'      => 'Slight stains',
                    'Manchas Graves Externo'     => 'Serius stains',
                    'Cascara Imperfecta'         => 'Imperfect shell',
                    'Mancha Dorada Leve'         => 'Slight stain golden',
                    'Mancha Dorada Grave'        => 'Serius stain golden',
                    'Otros Externos'             => 'Other defects',
                ]
            );



        $InternosChunk = collect(
            [
            //INTERNOS
            'Daño Insectos'             => $DanoInsectos,
            'Hongo Activo'              => $HongoActivo,
            'Hongo Inactivo'            => $HongoInactivo,
            'Resecas Leves'             => $ResecasLeves,
            'Resecas Graves'            => $ResecasGraves,
            'Manchas Leves Interno'     => $ManchasLevesInterno,
            'Manchas Graves Interno'    => $ManchasGravesInterno,
            'Vanas'                     => $Vanas,
            'Mancha Naranja'            => $ManchaNaranja,
            'Rancidez'                  => $Rancidez,
            'Membrana Adherida'         => $MembranaAdherida,
            'Otros Interno'             => $OtrosInterno,
                ]
            );


        $nombreInglesInternos = collect(
                [
                    'Daño Insectos'             => 'Insects damage',
                    'Hongo Activo'              => 'Active fungus',
                    'Hongo Inactivo'            => 'Inactive fungus',
                    'Resecas Leves'             => 'Slight shriveling',
                    'Resecas Graves'            => 'Slight shriveling',
                    'Manchas Leves Interno'     => 'Slight stains',
                    'Manchas Graves Interno'    => 'Serius stains',
                    'Vanas'                     => 'Empty nuts',
                    'Mancha Naranja'            => 'Orange spot',
                    'Rancidez'                  => 'Rancidity',
                    'Membrana Adherida'         => 'attached membrane',
                    'Otros Interno'             => 'Other defects',
                ]
            );


            $ExternosCriticalPoints  = $ExternosChunk->sortDesc()->take(4);
            $InternosCriticalPoints  = $InternosChunk->sortDesc()->take(4);

            $ExternosDefectos        = $ExternosChunk->sortDesc()->all();
            $InternosDefectos       = $InternosChunk->sortDesc()->all();


            $ExternosSumaDefectos        = $Precalibre+$CascoAbierto+$NuezQuebrada+$NuezTrizada+$NuezPartida+$PelonAdherido+$ManchasLevesExterno+$ManchasGravesExterno+$CascaraImperfecta+
            $ManchaDoradaLeve+$ManchaDoradaGrave+$OtrosExternos;


            $InternosSumaDefectos       = $DanoInsectos+$HongoActivo+$HongoInactivo+$ResecasLeves+$ResecasGraves+$ManchasLevesInterno+$ManchasGravesInterno+$Vanas+
            $ManchaNaranja+$Rancidez+$MembranaAdherida+$OtrosInterno;


            //COLORES
            $sumaTotalColores = $muestraFisrt->extra_light_porcent+$muestraFisrt->light_porcent+$muestraFisrt->light_ambar_porcent+$muestraFisrt->ambar_porcent+
            $muestraFisrt->amarillas_porcent;







        return view('Nueces.PreEmbarques.Informes.Informe')
            ->with('preEmbarques', $preEmbarques)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenesCount', $imagenesCount)
            ->with('sumaTotalColores', $sumaTotalColores)
            //Puntos Criticos
            ->with('ExternosCriticalPoints', $ExternosCriticalPoints)
            ->with('InternosCriticalPoints', $InternosCriticalPoints)
            ->with('ExternosDefectos', $ExternosDefectos)
            ->with('InternosDefectos', $InternosDefectos)
            ->with('ExternosSumaDefectos', $ExternosSumaDefectos)
            ->with('InternosSumaDefectos', $InternosSumaDefectos)
            ->with('nombreInglesInternos', $nombreInglesInternos)
            ->with('nombreInglesExternos', $nombreInglesExternos);



    }









    public function PdfInforme($url, $muestra, $id)
    {


        $preEmbarques        = NuecesPreEmbarque::find($id);
        $muestraFisrt        = NuecesPreEmbarqueMuestra::find($muestra);
        $muestras            = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->get();
        $imagenes            = NuecesPreEmbarqueImagen::orderBy('id', 'asc')->where('pre_embarque_id', $preEmbarques->id)->where('muestra_id', $muestra)->get();
        $imagenesCount       = NuecesPreEmbarqueImagen::orderBy('id', 'asc')->where('pre_embarque_id', $preEmbarques->id)->where('muestra_id', $muestra)->count();




         //NOTA FINAL REPORTE
        //EXTERNOS
        $Precalibre                 = $muestraFisrt->precalibre_porcent;
        $CascoAbierto               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('casco_abierto_externo_porcent');
        $NuezQuebrada               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('nuez_quebrada_externo_porcent');
        $NuezTrizada                = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('nuez_trizada_externo_porcent');
        $NuezPartida                = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('nuez_partida_externo_porcent');
        $PelonAdherido              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('pelon_adherido_externo_porcent');
        $ManchasLevesExterno        = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('machas_leves_externo_porcent');
        $ManchasGravesExterno       = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('manchas_graves_externo_porcent');
        $CascaraImperfecta          = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('cascara_imperfecta_externo_porcent');
        $ManchaDoradaLeve           = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('mancha_dorada_leve_externo_porcent');
        $ManchaDoradaGrave          = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('mancha_dorada_severo_externo_porcent');
        $OtrosExternos              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('otros_externo_porcent');
        $TotalExternos              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('total_extrenos_porcent');





        //INTERNOS
        $DanoInsectos               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('dano_insectos_interno_porcent');
        $HongoActivo                = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('hongo_activo_interno_porcent');
        $HongoInactivo              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('hongo_inactivo_interno_porcent');
        $ResecasLeves               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('resecas_leves_interno_porcent');
        $ResecasGraves              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('resecas_graves_interno_porcent');
        $ManchasLevesInterno        = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('manchas_leves_interno_porcent');
        $ManchasGravesInterno       = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('manchas_graves_interno_porcent');
        $Vanas                      = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('vanas_interno_porcent');
        $ManchaNaranja              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('mancha_naranja_interno_porcent');
        $Rancidez                   = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('rancidez_interno_porcent');
        $MembranaAdherida           = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('membrana_adherida_interno_porcent');
        $OtrosInterno               = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('otros_interno_porcent');
        $TotalInternos              = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->where('id', $muestra)->avg('total_internos_porcent');



        $ExternosChunk = collect(
            [
            //EXTERNOS
            'Precalibre'                 => $Precalibre,
            'Casco Abierto'              => $CascoAbierto,
            'Nuez Quebrada'              => $NuezQuebrada,
            'Nuez Trizada'               => $NuezTrizada,
            'Nuez Partida'               => $NuezPartida,
            'Pelón Adherido'             => $PelonAdherido,
            'Manchas Leves Externo'      => $ManchasLevesExterno,
            'Manchas Graves Externo'     => $ManchasGravesExterno,
            'Cascara Imperfecta'         => $CascaraImperfecta,
            'Mancha Dorada Leve'         => $ManchaDoradaLeve,
            'Mancha Dorada Grave'        => $ManchaDoradaGrave,
            'Otros Externos'             => $OtrosExternos,
            ]
            );


        $nombreInglesExternos = collect(
                [
                    'Precalibre'                 => 'Undersize',
                    'Casco Abierto'              => 'Open shell',
                    'Nuez Quebrada'              => 'Broken walnut',
                    'Nuez Trizada'               => 'Cracked walnut',
                    'Nuez Partida'               => 'Split walnut',
                    'Pelón Adherido'             => 'Adhering hull presence',
                    'Manchas Leves Externo'      => 'Slight stains',
                    'Manchas Graves Externo'     => 'Serius stains',
                    'Cascara Imperfecta'         => 'Imperfect shell',
                    'Mancha Dorada Leve'         => 'Slight stain golden',
                    'Mancha Dorada Grave'        => 'Serius stain golden',
                    'Otros Externos'             => 'Other defects',
                ]
            );



        $InternosChunk = collect(
            [
            //INTERNOS
            'Daño Insectos'             => $DanoInsectos,
            'Hongo Activo'              => $HongoActivo,
            'Hongo Inactivo'            => $HongoInactivo,
            'Resecas Leves'             => $ResecasLeves,
            'Resecas Graves'            => $ResecasGraves,
            'Manchas Leves Interno'     => $ManchasLevesInterno,
            'Manchas Graves Interno'    => $ManchasGravesInterno,
            'Vanas'                     => $Vanas,
            'Mancha Naranja'            => $ManchaNaranja,
            'Rancidez'                  => $Rancidez,
            'Membrana Adherida'         => $MembranaAdherida,
            'Otros Interno'             => $OtrosInterno,
                ]
            );


        $nombreInglesInternos = collect(
                [
                    'Daño Insectos'             => 'Insects damage',
                    'Hongo Activo'              => 'Active fungus',
                    'Hongo Inactivo'            => 'Inactive fungus',
                    'Resecas Leves'             => 'Slight shriveling',
                    'Resecas Graves'            => 'Slight shriveling',
                    'Manchas Leves Interno'     => 'Slight stains',
                    'Manchas Graves Interno'    => 'Serius stains',
                    'Vanas'                     => 'Empty nuts',
                    'Mancha Naranja'            => 'Orange spot',
                    'Rancidez'                  => 'Rancidity',
                    'Membrana Adherida'         => 'attached membrane',
                    'Otros Interno'             => 'Other defects',
                ]
            );


            $ExternosCriticalPoints  = $ExternosChunk->sortDesc()->take(4);
            $InternosCriticalPoints  = $InternosChunk->sortDesc()->take(4);

            $ExternosDefectos        = $ExternosChunk->sortDesc()->all();
            $InternosDefectos       = $InternosChunk->sortDesc()->all();


            $ExternosSumaDefectos        = $Precalibre+$CascoAbierto+$NuezQuebrada+$NuezTrizada+$NuezPartida+$PelonAdherido+$ManchasLevesExterno+$ManchasGravesExterno+$CascaraImperfecta+
            $ManchaDoradaLeve+$ManchaDoradaGrave+$OtrosExternos;


            $InternosSumaDefectos       = $DanoInsectos+$HongoActivo+$HongoInactivo+$ResecasLeves+$ResecasGraves+$ManchasLevesInterno+$ManchasGravesInterno+$Vanas+
            $ManchaNaranja+$Rancidez+$MembranaAdherida+$OtrosInterno;


            //COLORES
            $sumaTotalColores = $muestraFisrt->extra_light_porcent+$muestraFisrt->light_porcent+$muestraFisrt->light_ambar_porcent+$muestraFisrt->ambar_porcent+
            $muestraFisrt->amarillas_porcent;



            $datosColores     = [];
            $datosCalibres    = [];


            //COLORES
            $datosColores = [
                [
                    'name' => 'Extra Light',
                    'y' => round($muestraFisrt->extra_light_porcent, 1),
                    'color' => 'rgb(255, 242, 204)'
                ],
                [
                    'name' => 'Light',
                    'y' => round($muestraFisrt->light_porcent, 1),
                    'color' => 'rgb(255, 217, 102)'
                ],
                [
                    'name' => 'Light Ambar',
                    'y' => round($muestraFisrt->light_ambar_porcent, 1),
                    'color' => 'rgb(191, 143, 0)'
                ],
                [
                    'name' => 'Ambar',
                    'y' => round($muestraFisrt->ambar_porcent, 1),
                    'color' => 'rgb(128, 96, 0)'
                ],
                [
                    'name' => 'Yellow',
                    'y' => round($muestraFisrt->amarillas_porcent, 1),
                    'color' => 'rgb(255, 233, 0)'
                ],
            ];


            $labelsColor = array_column($datosColores, 'name');
            $dataColor = array_column($datosColores, 'y');
            $colorsColor = array_column($datosColores, 'color');

            // 3. Crear el objeto del gráfico para QuickChart
            $chartDataColores = json_encode([
                'type' => 'bar',
                'data' => [
                    'labels' => $labelsColor,
                    'datasets' => [
                        [
                            'label' => 'Color (%)',
                            'data' => $dataColor,
                            'backgroundColor' => $colorsColor,
                            'borderWidth' => 1,
                        ],
                    ],
                ],
            ]);

            // URL de QuickChart para generar el gráfico
            $quickChartUrlColores = 'https://quickchart.io/chart?c=' . urlencode($chartDataColores);

            // dd($quickChartUrlColores);







            //CALIBRES
            $datosCalibres[] = [
                'name' => '>36',
                'y' => round($muestraFisrt->cal_mayor_36_porcent, 1),
                'color' => 'rgb(65, 127, 135)'
            ];
            $datosCalibres[] = [
                'name' => '34-36',
                'y' => round($muestraFisrt->cal_34_36_porcent, 1),
                'color' => 'rgb(65, 127, 135)'
            ];
            $datosCalibres[] = [
                'name' => '32-34',
                'y' => round($muestraFisrt->cal_32_34_porcent, 1),
                'color' => 'rgb(65, 127, 135)'
            ];
            $datosCalibres[] = [
                'name' => '30-32',
                'y' => round($muestraFisrt->cal_30_32_porcent, 1),
                'color' => 'rgb(65, 127, 135)'
            ];
            $datosCalibres[] = [
                'name' => '28-30',
                'y' => round($muestraFisrt->cal_28_30_porcent, 1),
                'color' => 'rgb(65, 127, 135)'
            ];

             $datosCalibres[] = [
                'name' => '26-28',
                'y' => round($muestraFisrt->cal_26_28_porcent, 1),
                'color' => 'rgb(65, 127, 135)'
            ];

            $datosCalibres[] = [
                'name' => '< 26',
                'y' => round($muestraFisrt->cal_menor_26_porcent, 1),
                'color' => 'rgb(65, 127, 135)'
            ];

            $datosCalibres[] = [
                'name' => 'Pre Caliber',
                'y' => round($muestraFisrt->precalibre_porcent, 1),
                'color' => 'rgb(65, 127, 135)'
            ];


            $labelsCalibre = array_column($datosCalibres, 'name');
            $dataCalibre = array_column($datosCalibres, 'y');
            $calibreCalibre = array_column($datosCalibres, 'color');


            $chartDataCalibres = json_encode([
                'type' => 'bar',
                'data' => [
                    'labels' => $labelsCalibre,
                    'datasets' => [
                        [
                            'label' => 'Size (%)',
                            'data' => $dataCalibre,
                            'backgroundColor' => $calibreCalibre,
                            'borderWidth' => 1,
                        ]
                    ],
                ],
            ]);

            // URL de QuickChart para generar el gráfico
            $quickChartUrlCalibres = 'https://quickchart.io/chart?c=' . urlencode($chartDataCalibres);










            $pdf = PDF::loadView('Nueces.PreEmbarques.Informes.PDFInforme',
                compact(
                'preEmbarques',
                'muestraFisrt',
                'muestras',
                'imagenes',
                'imagenesCount',
                'sumaTotalColores',
                //Puntos Criticos
                'ExternosCriticalPoints',
                'InternosCriticalPoints',
                'ExternosDefectos',
                'InternosDefectos',
                'ExternosSumaDefectos',
                'InternosSumaDefectos',
                'nombreInglesInternos',
                'nombreInglesExternos',
                'quickChartUrlColores',
                'quickChartUrlCalibres',
              ));

              $pdf->set_option('isRemoteEnabled', true);
              $pdf->set_option('isHtml5ParserEnabled', true);
              $pdf->set_option('defaultFont', 'sans-serif');
             //  $pdf->setPaper('LETTER', 'landscape');


            return $pdf->stream('PRE-SHIPMENT REPORT OF WALNUTS - ORDER-'.$preEmbarques->orden.'.Pdf');



    }







}
