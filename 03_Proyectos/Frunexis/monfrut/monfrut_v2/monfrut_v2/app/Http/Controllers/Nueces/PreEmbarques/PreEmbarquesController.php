<?php

namespace App\Http\Controllers\Nueces\PreEmbarques;

use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Data\Nave;
use App\Models\Data\Planta;
use App\Models\Especies\Calibre;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarque;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueImagen;
use App\Models\Nueces\PreEmbarque\NuecesPreEmbarqueMuestra;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;




class PreEmbarquesController extends Controller
{




    public function __construct()
    {
        $this->middleware('auth');
    }





    //INDEX
    public function Index(Request $request)
    {


        //Temporada
        $temporada          = UsoTemporada::find(1);
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }


        $exportadoras        = Exportadora::where('id', 1)->where('estado', 'Activo')->get();
        $especies            = Especie::find(12);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('id', 1)->where('estado', 'Activo')->get();
        $plantasCount        = Planta::count();
        $naves               = Nave::orderBy('nombre')->where('estado', 'Activo')->get();


        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestVariedades             = $request->variedad_id;
        $RequestContenedores           = $request->contenedor;
        $RequestNaves                  = $request->nave;





        $preEmbarques   = NuecesPreEmbarque::whereBetween('fecha', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Variedades($RequestVariedades)
            ->Contenedores($RequestContenedores)
            ->Naves($RequestNaves)
            ->orderBy('id', 'Desc')
            ->paginate(10);






        return view('Nueces.PreEmbarques.Index')
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('preEmbarques', $preEmbarques)
            ->with('inspectores', $inspectores)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount)
            ->with('naves', $naves);



    }








    //GUARDAR
    public function Save(Request $request)
    {

         //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;

        //Find
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);

        //Códigos
        $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedades->nombre)->substr(0, 1);



        $preEmbarques = new NuecesPreEmbarque();
        $preEmbarques->fecha                     = $request->fecha;
        $preEmbarques->exportadora               = $exportadoras->nombre;
        $preEmbarques->exportadora_id            = $exportadoras->id;
        $preEmbarques->orden                     = Str::upper($request->orden);
        $preEmbarques->especie                   = $especies->nombre;
        $preEmbarques->especie_id                = $especies->id;
        $preEmbarques->variedad                  = $variedades->nombre;
        $preEmbarques->variedad_id               = $variedades->id;
        $preEmbarques->contenedor                = Str::upper($request->contenedor);
        $preEmbarques->fecha_despacho            = $request->fecha_despacho;
        $preEmbarques->nave                      = $request->nave;
        $preEmbarques->planta                    = $request->planta;
        $preEmbarques->responsable               = 'QUALITY DEPARTMENT';
        $preEmbarques->verificacion              = 'QUALITY ASSURANCE MANAGER';
        $preEmbarques->estado                    = 'Activo';
        $preEmbarques->estado_email              = '';
        $preEmbarques->save();



        $preEmbarquesFind = NuecesPreEmbarque::find($preEmbarques->id);
        $preEmbarquesFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'PE-'.$preEmbarquesFind->id);
        $preEmbarquesFind->url                        = Str::uuid().'-'.$preEmbarquesFind->id;
        $preEmbarquesFind->save();



        $muestras = new NuecesPreEmbarqueMuestra();
        $muestras->codigo                   = $preEmbarquesFind->codigo;
        $muestras->fecha                    = $preEmbarques->fecha;
        $muestras->exportadora              = $preEmbarques->exportadora;
        $muestras->exportadora_id           = $preEmbarques->exportadora_id;
        $muestras->orden                    = $preEmbarques->orden;
        $muestras->especie                  = $preEmbarques->especie;
        $muestras->especie_id               = $preEmbarques->especie_id;
        $muestras->variedad                 = $preEmbarques->variedad;
        $muestras->variedad_id              = $preEmbarques->variedad_id;
        $muestras->contenedor               = $preEmbarques->contenedor;
        $muestras->fecha_despacho           = $preEmbarques->fecha_despacho;
        $muestras->nave                     = $preEmbarques->nave;
        $muestras->planta                   = $preEmbarques->planta;

        //MUESTRA
        $muestras->numero                   = 1;
        $muestras->frutos_muestras          = '100';
        $muestras->pre_embarque_id          = $preEmbarques->id;
        $muestras->save();


        return redirect(url('Nueces/PreEmbarques/Muestra', ['id' => $preEmbarques->id, 'muestra' => $muestras->id ]))
                ->with('Guardar-registro', 'ok');


    }





    //INFORMACION INFORME
    public function Info($id)
    {

    $preEmbarques        = NuecesPreEmbarque::find($id);
    $muestras            = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->get();
    $muestrasCount       = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->count();

    $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
    $especies            = Especie::find(12);
    $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
    $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
    $plantas             = Planta::orderBy('nombre')->where('id', 1)->where('estado', 'Activo')->get();
    $plantasCount        = Planta::count();
    $naves               = Nave::orderBy('nombre')->where('estado', 'Activo')->get();




        return view('Nueces.PreEmbarques.Informacion')
        ->with('preEmbarques', $preEmbarques)
        ->with('muestras', $muestras)
        ->with('muestrasCount', $muestrasCount)
        ->with('exportadoras', $exportadoras)
        ->with('especies', $especies)
        ->with('variedades', $variedades)
        ->with('inspectores', $inspectores)
        ->with('plantas', $plantas)
        ->with('plantasCount', $plantasCount)
        ->with('naves', $naves);

    }






    //UPDATE INFO
    public function InfoUpdate(Request $request, $id)
    {


        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        //Find
        $preEmbarques       = NuecesPreEmbarque::find($id);


        //Find
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);



        //Códigos
        $CodEspecie        = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad       = Str::of($variedades->nombre)->substr(0, 1);


        $preEmbarques->fecha                     = $request->fecha;
        $preEmbarques->exportadora               = $exportadoras->nombre;
        $preEmbarques->exportadora_id            = $exportadoras->id;
        $preEmbarques->orden                     = Str::upper($request->orden);
        $preEmbarques->especie                   = $especies->nombre;
        $preEmbarques->especie_id                = $especies->id;
        $preEmbarques->variedad                  = $variedades->nombre;
        $preEmbarques->variedad_id               = $variedades->id;
        $preEmbarques->contenedor                = Str::upper($request->contenedor);
        $preEmbarques->fecha_despacho            = $request->fecha_despacho;
        $preEmbarques->nave                      = $request->nave;
        $preEmbarques->planta                    = $request->planta;
        $preEmbarques->responsable               = $request->responsable;
        $preEmbarques->verificacion              = $request->verificacion;
        $preEmbarques->estado                    = $request->estado;
        $preEmbarques->save();


        $preEmbarquesFind = NuecesPreEmbarque::find($preEmbarques->id);
        $preEmbarquesFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'PE-'.$preEmbarquesFind->id);
        $preEmbarquesFind->save();



        //Muestra
        NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)
        ->update([
            "codigo"                    => $preEmbarquesFind->codigo,
            "fecha"                     => $preEmbarques->fecha,
            "exportadora"               => $preEmbarques->exportadora,
            "exportadora_id"            => $preEmbarques->exportadora_id,
            "orden"                     => $preEmbarques->orden,
            "especie"                   => $preEmbarques->especie,
            "especie_id"                => $preEmbarques->especie_id,
            "variedad"                  => $preEmbarques->variedad,
            "variedad_id"               => $preEmbarques->variedad_id,
            "contenedor"                => $preEmbarques->contenedor,
            "fecha_despacho"            => $preEmbarques->fecha_despacho,
            "nave"                      => $preEmbarques->nave,
            "planta"                    => $preEmbarques->planta,

        ]);

        return back()
            ->with('Update-registro', 'ok');


    }






    //ELIMINAR RECEPCION
    public function Delete($id)
    {

        $imagenes =  NuecesPreEmbarqueImagen::where('pre_embarque_id', $id)->get();

        foreach ($imagenes as $delete) {

            $imagenesDelete = NuecesPreEmbarqueImagen::where('id', $delete->id)->first();
             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }

         }

         $preEmbarques  = NuecesPreEmbarque::find($id);
         $preEmbarques->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }
























    //****************************************MUESTRAS************************************************ */
    //MUESTRA
    public function Samples($id, $muestra)
    {

        $preEmbarques    = NuecesPreEmbarque::find($id);
        $muestraFisrt    = NuecesPreEmbarqueMuestra::find($muestra);
        $muestras        = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->get();
        $imagenes        = NuecesPreEmbarqueImagen::orderBy('id', 'asc')->where('pre_embarque_id', $preEmbarques->id)->where('muestra_id', $muestraFisrt->id)->get();
        $imagenCount     = NuecesPreEmbarqueImagen::orderBy('id', 'asc')->where('pre_embarque_id', $preEmbarques->id)->where('muestra_id', $muestraFisrt->id)->count();

        //Calibres
        $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $preEmbarques->exportadora_id)->where('especie_id', $preEmbarques->especie_id)->where('variedad_id', $preEmbarques->variedad_id)->where('estado', 'Activo')->count();
        if($CalibresVariedad > 0){
            $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $preEmbarques->exportadora_id)->where('especie_id', $preEmbarques->especie_id)->where('variedad_id', $preEmbarques->variedad_id)->where('estado', 'Activo')->get();
        } else {
            $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $preEmbarques->exportadora_id)->where('especie_id', $preEmbarques->especie_id)->where('estado', 'Activo')->get();
        }


        $sumaCalibres    = $muestraFisrt->cal_menor_26_porcent+$muestraFisrt->cal_26_28_porcent+$muestraFisrt->cal_28_30_porcent+$muestraFisrt->cal_30_32_porcent+
        $muestraFisrt->cal_32_34_porcent+$muestraFisrt->cal_34_36_porcent+$muestraFisrt->cal_mayor_36_porcent;

        $sumaColores     = $muestraFisrt->extra_light_porcent+$muestraFisrt->light_porcent+$muestraFisrt->light_ambar_porcent+$muestraFisrt->ambar_porcent+
        $muestraFisrt->amarillas_porcent;



        return view('Nueces.PreEmbarques.Muestra')
            ->with('preEmbarques', $preEmbarques)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('sumaCalibres', $sumaCalibres)
            ->with('sumaColores', $sumaColores)
            ->with('calibres', $calibres);


    }









     //UPDATE MUESTRAS
    public function SamplesUpdate(Request $request, $id)
    {

        $preEmbarques          = NuecesPreEmbarque::find($id);
        $muestras              = NuecesPreEmbarqueMuestra::find($request->muestra_id);



        $muestras->frutos_muestras                          = $request->frutos_muestras;
        $muestras->peso_muestra                             = $request->peso_muestra;
        // $muestras->peso_muestra_calibres                    = $request->peso_muestra_calibres;
        $muestras->peso_semillas                            = $request->peso_semillas;
        $muestras->humedad_1                                = $request->humedad_1;
        $muestras->calibre                                  = $request->calibre;
        // $muestras->humedad_2                                = $request->humedad_2;


        //EXTERNOS
        $muestras->casco_abierto_externo                      = $request->casco_abierto_externo;
        $muestras->casco_abierto_externo_porcent              = $request->casco_abierto_externo_porcent;
        $muestras->nuez_quebrada_externo                      = $request->nuez_quebrada_externo;
        $muestras->nuez_quebrada_externo_porcent              = $request->nuez_quebrada_externo_porcent;
        $muestras->nuez_trizada_externo                       = $request->nuez_trizada_externo;
        $muestras->nuez_trizada_externo_porcent               = $request->nuez_trizada_externo_porcent;
        $muestras->nuez_partida_externo                       = $request->nuez_partida_externo;
        $muestras->nuez_partida_externo_porcent               = $request->nuez_partida_externo_porcent;
        $muestras->pelon_adherido_externo                     = $request->pelon_adherido_externo;
        $muestras->pelon_adherido_externo_porcent             = $request->pelon_adherido_externo_porcent;
        $muestras->machas_leves_externo                       = $request->machas_leves_externo;
        $muestras->machas_leves_externo_porcent               = $request->machas_leves_externo_porcent;
        $muestras->manchas_graves_externo                     = $request->manchas_graves_externo;
        $muestras->manchas_graves_externo_porcent             = $request->manchas_graves_externo_porcent;
        $muestras->cascara_imperfecta_externo                 = $request->cascara_imperfecta_externo;
        $muestras->cascara_imperfecta_externo_porcent         = $request->cascara_imperfecta_externo_porcent;
        $muestras->mancha_dorada_leve_externo                 = $request->mancha_dorada_leve_externo;
        $muestras->mancha_dorada_leve_externo_porcent         = $request->mancha_dorada_leve_externo_porcent;
        $muestras->mancha_dorada_severo_externo               = $request->mancha_dorada_severo_externo;
        $muestras->mancha_dorada_severo_externo_porcent       = $request->mancha_dorada_severo_externo_porcent;
        $muestras->otros_externo                              = $request->otros_externo;
        $muestras->otros_externo_porcent                      = $request->otros_externo_porcent;
        $muestras->cascara_sana_externo                       = $request->cascara_sana_externo;
        $muestras->cascara_sana_externo_porcent               = $request->cascara_sana_externo_porcent;
        $muestras->unidades_ncc_kg                            = $request->unidades_ncc_kg;
        $muestras->total_extrenos                             = $request->total_extrenos;
        $muestras->total_extrenos_porcent                     = $request->total_extrenos_porcent;

        //INTERNOS
        $muestras->dano_insectos_interno                      = $request->dano_insectos_interno;
        $muestras->dano_insectos_interno_porcent              = $request->dano_insectos_interno_porcent;
        $muestras->hongo_activo_interno                       = $request->hongo_activo_interno;
        $muestras->hongo_activo_interno_porcent               = $request->hongo_activo_interno_porcent;
        $muestras->hongo_inactivo_interno                     = $request->hongo_inactivo_interno;
        $muestras->hongo_inactivo_interno_porcent             = $request->hongo_inactivo_interno_porcent;
        $muestras->resecas_leves_interno                      = $request->resecas_leves_interno;
        $muestras->resecas_leves_interno_porcent              = $request->resecas_leves_interno_porcent;
        $muestras->resecas_graves_interno                     = $request->resecas_graves_interno;
        $muestras->resecas_graves_interno_porcent             = $request->resecas_graves_interno_porcent;
        $muestras->manchas_leves_interno                      = $request->manchas_leves_interno;
        $muestras->manchas_leves_interno_porcent              = $request->manchas_leves_interno_porcent;
        $muestras->manchas_graves_interno                     = $request->manchas_graves_interno;
        $muestras->manchas_graves_interno_porcent             = $request->manchas_graves_interno_porcent;
        $muestras->vanas_interno                              = $request->vanas_interno;
        $muestras->vanas_interno_porcent                      = $request->vanas_interno_porcent;
        $muestras->mancha_naranja_interno                     = $request->mancha_naranja_interno;
        $muestras->mancha_naranja_interno_porcent             = $request->mancha_naranja_interno_porcent;
        $muestras->rancidez_interno                           = $request->rancidez_interno;
        $muestras->rancidez_interno_porcent                   = $request->rancidez_interno_porcent;
        $muestras->membrana_adherida_interno                  = $request->membrana_adherida_interno;
        $muestras->membrana_adherida_interno_porcent          = $request->membrana_adherida_interno_porcent;
        $muestras->otros_interno                              = $request->otros_interno;
        $muestras->otros_interno_porcent                      = $request->otros_interno_porcent;
        $muestras->semilla_sana_interno                       = $request->semilla_sana_interno;
        $muestras->semilla_sana_interno_porcent               = $request->semilla_sana_interno_porcent;
        $muestras->total_internos                             = $request->total_internos;
        $muestras->total_internos_porcent                     = $request->total_internos_porcent;

        //OTROS
        $muestras->observaciones                             = $request->observaciones;
        //    $muestras->pre_embarque_id                           = $preEmbarques->id;
        $muestras->save();


        //SUMA PRECALIBRE
        $precalibreSumPorcent = $muestras->cal_menor_26_porcent+$muestras->cal_26_28_porcent+$muestras->cal_28_30_porcent;


        //SEGREGACION CASCARA
        $quebradasPartidas = $muestras->nuez_quebrada_externo_porcent+$muestras->nuez_partida_externo_porcent;

        //NOTA A
        if($quebradasPartidas >= 0 && $quebradasPartidas <= 10.0){
            $notaExternos  = 'A';
            $causaExternos = '';
        } else if($muestras->mancha_dorada_severo_externo_porcent >= 0 && $muestras->mancha_dorada_severo_externo_porcent <= 10.0){
            $notaExternos  = 'A';
            $causaExternos = '';

        } else if($precalibreSumPorcent >= 0 && $precalibreSumPorcent <= 10.0){
            $notaExternos  = 'A';
            $causaExternos = '';
        }


        //NOTA B
        if($quebradasPartidas >= 10.0001 && $quebradasPartidas <= 30.0){
            $notaExternos = 'B';
            $causaExternos = 'BROKEN - SPLIT';
        } else if($muestras->mancha_dorada_severo_externo_porcent >= 10.0001 && $muestras->mancha_dorada_severo_externo_porcent <= 30.0){
            $notaExternos  = 'B';
            $causaExternos = 'SERIUS STAIN GOLDEN';
        }  else if($precalibreSumPorcent >= 10.0001 && $precalibreSumPorcent <= 30.0){
            $notaExternos  = 'B';
            $causaExternos = 'UNDERSIZE';
        }

        //NOTA C
        if($quebradasPartidas >= 30.0001){
            $notaExternos  = 'C';
            $causaExternos = 'BROKEN - SPLIT';
        } else if($muestras->mancha_dorada_severo_externo_porcent >= 30.0001){
            $notaExternos  = 'C';
            $causaExternos = 'SERIUS STAIN GOLDEN';
        } else if($muestras->precalibreSumPorcent >= 30.0001){
            $notaExternos  = 'C';
            $causaExternos = 'UNDERSIZE';
        }




            //SEGREGACION SEMILLA
            //NOTA 1
        if($muestras->semilla_sana_interno_porcent >= 85.0){
            $notaInternos  = '1';
            $causaInternos = '';
        } else if($muestras->amarillas_porcent >= 0 && $muestras->amarillas_porcent <= 4.0){
            $notaInternos  = '1';
            $causaInternos = '';
        }

        //NOTA 2
        if($muestras->semilla_sana_interno_porcent >= 70.0 && $muestras->semilla_sana_interno_porcent <= 84.999){
            $notaInternos  = '2';
            $causaInternos = '% HEALTHY SEED';
        } else if($muestras->amarillas_porcent >= 4.0001 && $muestras->amarillas_porcent <= 10.0){
            $notaInternos  = '2';
            $causaInternos = 'YELLOW';
        }

        //NOTA 3
        if($muestras->semilla_sana_interno_porcent > 0 && $muestras->semilla_sana_interno_porcent <= 69.999){
            $notaInternos  = '3';
            $causaInternos = '% HEALTHY SEED';
        } else if($muestras->amarillas_porcent >= 10.0001){
            $notaInternos  = '3';
            $causaInternos = 'YELLOW';
        }


        //RENDIMIENTO
        if($muestras->peso_muestra > 0){
            $rendimientoPorcent = $muestras->peso_semillas*100/$muestras->peso_muestra;
        } else {
            $rendimientoPorcent = 0;
        }

        if($rendimientoPorcent > 0){

            $rendimientoComestiblePorcent = $rendimientoPorcent-$muestras->vanas_interno_porcent-$muestras->hongo_activo_interno_porcent-$muestras->resecas_graves_interno_porcent;

        } else {
            $rendimientoComestiblePorcent = 0;
        }


        //SEMILLA SANA
        $totalSemillaSanaFrutos    = $muestras->frutos_muestras-$muestras->total_internos-$muestras->light_ambar-$muestras->ambar-$muestras->amarillas;
        $totalSemillaSanaPorcent   = 100-$muestras->total_internos_porcent-$muestras->light_ambar_porcent-$muestras->ambar_porcent-$muestras->amarillas_porcent;

        $muestras->semilla_sana_interno                = $totalSemillaSanaFrutos;
        $muestras->semilla_sana_interno_porcent        = number_format($totalSemillaSanaPorcent, 2);
        $muestras->nota_externos                       = $notaExternos;
        $muestras->causa_externos                      = $causaExternos;
        $muestras->nota_internos                       = $notaInternos;
        $muestras->causa_internos                      = $causaInternos;
        $muestras->rendimiento_porcent                 = number_format($rendimientoPorcent, 2);
        $muestras->rendimiento_comestible_porcent      = number_format($rendimientoComestiblePorcent, 2);
        $muestras->save();



        return back()
            ->with('Guardar-registro', 'ok');
    }







    //AGREGAR NUEVA MUESTRA INSPECCION
    public function SamplesNew($id)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;



        $preEmbarques         = NuecesPreEmbarque::find($id);



        // $lastNumber = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)->latest('numero')->value('numero');
        // $Number = ($lastNumber ?? 0) + 1;



        $muestras = new NuecesPreEmbarqueMuestra();
        $muestras->codigo                   = $preEmbarques->codigo;
        $muestras->fecha                    = $preEmbarques->fecha;
        $muestras->exportadora              = $preEmbarques->exportadora;
        $muestras->exportadora_id           = $preEmbarques->exportadora_id;
        $muestras->orden                    = $preEmbarques->orden;
        $muestras->especie                  = $preEmbarques->especie;
        $muestras->especie_id               = $preEmbarques->especie_id;
        $muestras->variedad                 = $preEmbarques->variedad;
        $muestras->variedad_id              = $preEmbarques->variedad_id;
        $muestras->contenedor               = $preEmbarques->contenedor;
        $muestras->fecha_despacho           = $preEmbarques->fecha_despacho;
        $muestras->nave                     = $preEmbarques->nave;
        $muestras->planta                   = $preEmbarques->planta;


        // $muestras->numero                   = $Number;
        $muestras->frutos_muestras          = '100';
        $muestras->pre_embarque_id          = $preEmbarques->id;
        $muestras->save();


        $muestrasGet = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)
            ->orderBy('id', 'asc')
            ->get();

        $contador = 1;
        foreach($muestrasGet as $item) {
            $item->numero = $contador;
            $item->save();
            $contador++;
        }



         return redirect(url('Nueces/PreEmbarques/Muestra', ['id' => $preEmbarques->id, 'muestra' => $muestras->id ]))
                ->with('Guardar-registro', 'ok');

    }





    //ELIMINAR MUESTRA INFORME
    public function SamplesDelete($id)
    {

        $muestras         =  NuecesPreEmbarqueMuestra::find($id);
        $preEmbarques     =  NuecesPreEmbarque::find($muestras->pre_embarque_id);
        $imagenes         =  NuecesPreEmbarqueImagen::where('pre_embarque_id', $preEmbarques->id)->where('muestra_id', $muestras->id)->get();

        // dd($preEmbarques->id);

        foreach ($imagenes as $delete) {
            $imagenesDelete = NuecesPreEmbarqueImagen::where('id', $delete->id)->first();
            if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
        }


        $muestras->delete();




        $muestrasGet = NuecesPreEmbarqueMuestra::where('pre_embarque_id', $preEmbarques->id)
            ->orderBy('id', 'asc')
            ->get();

        $contador = 1;
        foreach($muestrasGet as $item) {
            $item->numero = $contador;
            $item->save();
            $contador++;
        }



        return back()
            ->with('Delete-registro', 'ok');


    }























}
