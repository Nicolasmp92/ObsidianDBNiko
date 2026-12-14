<?php

namespace App\Http\Controllers\Nueces\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Nueces\Recepciones\NuecesRecepcion;
use App\Models\Nueces\Recepciones\NuecesRecepcionImagen;
use App\Models\Nueces\Recepciones\NuecesRecepcionMuestra;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;





class NuecesInformeRecepcionController extends Controller
{


    public function Informe($url, $muestra)
    {


        $recepciones         = NuecesRecepcion::where('url', $url)->first();
        $muestraFisrt        = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = NuecesRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = NuecesRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();




         //NOTA FINAL REPORTE
        //EXTERNOS
        $Precalibre                 = $muestraFisrt->precalibre_porcent;
        $CascoAbierto               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('casco_abierto_externo_porcent');
        $NuezQuebrada               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('nuez_quebrada_externo_porcent');
        $NuezTrizada                = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('nuez_trizada_externo_porcent');
        $NuezPartida                = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('nuez_partida_externo_porcent');
        $PelonAdherido              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pelon_adherido_externo_porcent');
        $ManchasLevesExterno        = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machas_leves_externo_porcent');
        $ManchasGravesExterno       = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_graves_externo_porcent');
        $CascaraImperfecta          = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('cascara_imperfecta_externo_porcent');
        $ManchaDoradaLeve           = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('mancha_dorada_leve_externo_porcent');
        $ManchaDoradaGrave          = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('mancha_dorada_severo_externo_porcent');
        $OtrosExternos              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_externo_porcent');
        $TotalExternos              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('total_extrenos_porcent');





        //INTERNOS
        $DanoInsectos               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_insectos_interno_porcent');
        $HongoActivo                = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('hongo_activo_interno_porcent');
        $HongoInactivo              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('hongo_inactivo_interno_porcent');
        $ResecasLeves               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('resecas_leves_interno_porcent');
        $ResecasGraves              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('resecas_graves_interno_porcent');
        $ManchasLevesInterno        = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_leves_interno_porcent');
        $ManchasGravesInterno       = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_graves_interno_porcent');
        $Vanas                      = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('vanas_interno_porcent');
        $ManchaNaranja              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('mancha_naranja_interno_porcent');
        $Rancidez                   = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('rancidez_interno_porcent');
        $MembranaAdherida           = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('membrana_adherida_interno_porcent');
        $OtrosInterno               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_interno_porcent');
        $TotalInternos              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('total_internos_porcent');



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






        //Imagenes
        $imagenes        = NuecesRecepcionImagen::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $Countimagenes   = NuecesRecepcionImagen::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();




        return view('Nueces.Recepciones.Informes.Informe')
            ->with('recepciones', $recepciones)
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
            ->with('nombreInglesExternos', $nombreInglesExternos)
            //Imagenes
            ->with('imagenes', $imagenes)
            ->with('Countimagenes', $Countimagenes);



    }














    public function PDFInforme($url, $muestra)
    {



        $recepciones         = NuecesRecepcion::where('url', $url)->first();
        $muestraFisrt        = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras            = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes            = NuecesRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenesCount       = NuecesRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();




         //NOTA FINAL REPORTE
        //EXTERNOS
        $Precalibre                 = $muestraFisrt->precalibre_porcent;
        $CascoAbierto               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('casco_abierto_externo_porcent');
        $NuezQuebrada               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('nuez_quebrada_externo_porcent');
        $NuezTrizada                = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('nuez_trizada_externo_porcent');
        $NuezPartida                = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('nuez_partida_externo_porcent');
        $PelonAdherido              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('pelon_adherido_externo_porcent');
        $ManchasLevesExterno        = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('machas_leves_externo_porcent');
        $ManchasGravesExterno       = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_graves_externo_porcent');
        $CascaraImperfecta          = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('cascara_imperfecta_externo_porcent');
        $ManchaDoradaLeve           = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('mancha_dorada_leve_externo_porcent');
        $ManchaDoradaGrave          = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('mancha_dorada_severo_externo_porcent');
        $OtrosExternos              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_externo_porcent');
        $TotalExternos              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('total_extrenos_porcent');





        //INTERNOS
        $DanoInsectos               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('dano_insectos_interno_porcent');
        $HongoActivo                = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('hongo_activo_interno_porcent');
        $HongoInactivo              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('hongo_inactivo_interno_porcent');
        $ResecasLeves               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('resecas_leves_interno_porcent');
        $ResecasGraves              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('resecas_graves_interno_porcent');
        $ManchasLevesInterno        = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_leves_interno_porcent');
        $ManchasGravesInterno       = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('manchas_graves_interno_porcent');
        $Vanas                      = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('vanas_interno_porcent');
        $ManchaNaranja              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('mancha_naranja_interno_porcent');
        $Rancidez                   = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('rancidez_interno_porcent');
        $MembranaAdherida           = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('membrana_adherida_interno_porcent');
        $OtrosInterno               = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('otros_interno_porcent');
        $TotalInternos              = NuecesRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('total_internos_porcent');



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




        //Imagenes
        $imagenes        = NuecesRecepcionImagen::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $Countimagenes   = NuecesRecepcionImagen::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $fecha           = Carbon::now();



        $pdf = PDF::loadView('Nueces.Recepciones.Informes.PDFInforme',
                compact(
                'fecha',
                'recepciones',
                'muestraFisrt',
                'muestras',
                'imagenes',
                'imagenesCount',
                //Puntos Criticos
                'ExternosCriticalPoints',
                'InternosCriticalPoints',
                'ExternosDefectos',
                'InternosDefectos',
                'ExternosSumaDefectos',
                'InternosSumaDefectos',
                'nombreInglesInternos',
                'nombreInglesExternos',
                //Imagenes
                'imagenes',
                'Countimagenes',
              ));

              $pdf->set_option('isRemoteEnabled', true);
              $pdf->set_option('defaultFont', 'sans-serif');
             //  $pdf->setPaper('LETTER', 'landscape');


              return $pdf->stream("Informe de Recepciones de Nueces.Pdf");


    }








}
