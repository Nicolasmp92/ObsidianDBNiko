<?php

namespace App\Http\Controllers\Nueces\Ensacado;

use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Data\NormaCalidad;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibre;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Nueces\Ensacado\NuecesEnsacado;
use App\Models\Nueces\Ensacado\NuecesEnsacadoAnalisisSemilla;
use App\Models\Nueces\Ensacado\NuecesEnsacadoDescarte;
use App\Models\Nueces\Ensacado\NuecesEnsacadoDescarteImagen;
use App\Models\Nueces\Ensacado\NuecesEnsacadoEmbalaje;
use App\Models\Nueces\Ensacado\NuecesEnsacadoImagen;
use App\Models\Nueces\Ensacado\NuecesEnsacadoMuestra;
use App\Models\Nueces\Ensacado\NuecesEnsacadoPesosEnvases;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;




class NuecesProcesosController extends Controller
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



        $exportadoras        = Exportadora::orderBy('nombre')->where('id', 1)->get();
        $especies            = Especie::find(12);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();

        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;




        $procesos   = NuecesEnsacado::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);


        return view('Nueces.Ensacado.Index')
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies)
            ->with('inspectores', $inspectores)
            ->with('productores', $productores)
            ->with('procesos', $procesos)
            ->with('variedades', $variedades);


    }







    //SAVE
    public function Save(Request $request)
    {


         //Temporada
         $temporada          = UsoTemporada::find(1);

         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


         //Find
         $exportadora        = Exportadora::find($request->exportadora_id);
         $productor          = Productor::find($request->productor_id);
         $campo              = ProductorCampo::find($request->campo_id);
         $especie            = Especie::find($request->especie_id);
         $variedad           = Variedad::find($request->variedad_id);

         $embalajeFind       = ExportadoraEmbalaje::find($request->embalaje_id);


        //Códigos
        $CodEspecie           = Str::of($especie->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedad->nombre)->substr(0, 1);



        $procesos = new NuecesEnsacado();

        $procesos->proceso                   = $request->proceso;
        $procesos->exportadora               = $exportadora->nombre;
        $procesos->exportadora_id            = $exportadora->id;
        $procesos->productor                 = $productor->razon_social;
        $procesos->productor_id              = $productor->id;
        $procesos->campo_id                  = $campo->id;
        $procesos->campo                     = $campo->nombre;
        $procesos->csg                       = $campo->csg;
        $procesos->temporada                 = $temporada->temporada;
        $procesos->especie                   = $especie->nombre;
        $procesos->especie_id                = $especie->id;
        $procesos->variedad                  = $variedad->nombre;
        $procesos->variedad_id               = $variedad->id;
        $procesos->fecha_proceso             = $request->fecha_proceso;
        $procesos->planta                    = $request->planta;
        $procesos->estado_email              = '';
        $procesos->estado                    = 'Activo';
        $procesos->inspector                 = $request->inspector;
        $procesos->turno                     = $request->turno;
        $procesos->save();


        $procesoFind    = NuecesEnsacado::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->url                       = Str::uuid().'-'.$procesoFind->id;
        $procesoFind->save();






        $embalajes = new NuecesEnsacadoEmbalaje();
        $embalajes->proceso                  = $procesos->proceso;
        $embalajes->codigo                   = $procesoFind->codigo;
        $embalajes->exportadora              = $procesos->exportadora;
        $embalajes->exportadora_id           = $procesos->exportadora_id;
        $embalajes->productor                = $procesos->productor;
        $embalajes->productor_id             = $procesos->productor_id;
        $embalajes->campo_id                 = $procesos->campo_id;
        $embalajes->campo                    = $procesos->campo;
        $embalajes->csg                      = $procesos->csg;
        $embalajes->temporada                = $procesos->temporada;
        $embalajes->especie                  = $procesos->especie;
        $embalajes->especie_id               = $procesos->especie_id;
        $embalajes->variedad                 = $procesos->variedad;
        $embalajes->variedad_id              = $procesos->variedad_id;
        $embalajes->fecha_proceso            = $procesos->fecha_proceso;
        $embalajes->planta                   = $procesos->planta;

        //Embalaje
        $embalajes->embalaje                 = $embalajeFind->embalaje;
        $embalajes->envase                   = $embalajeFind->envase;
        $embalajes->etiqueta                 = $embalajeFind->etiqueta;
        $embalajes->tipo                     = $embalajeFind->tipo;
        $embalajes->categoria                = $embalajeFind->categoria;
        $embalajes->numero                   = '1';
        $embalajes->observaciones            = $request->observaciones;
        $embalajes->proceso_id               = $procesos->id;
        $embalajes->save();




        return redirect(url('Nueces/Ensacado/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
            ->with('Guardar-registro', 'ok');

    }








    //INFO
    public function Info($id)
    {

        $procesos            = NuecesEnsacado::find($id);
        $embalajes           = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajesData       = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
        $exportadoras        = Exportadora::orderBy('nombre')->where('id', 1)->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::find(12);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', $procesos->exportadora_id)->get();

        $normasCalidad       = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount  = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();



        return view('Nueces.Ensacado.Informacion')
            ->with('procesos', $procesos)
            ->with('exportadoras', $exportadoras)
            ->with('inspectores', $inspectores)
            ->with('embalajes', $embalajes)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('csgList', $csgList)
            ->with('embalajesData', $embalajesData)
            ->with('normasCalidad', $normasCalidad)
            ->with('normasCalidadCount', $normasCalidadCount);
    }







    //INFO UPDATE
    public function InfoUpdate(Request $request, $id)
    {

         $procesos   = NuecesEnsacado::find($id);

         //Find
         $exportadora        = Exportadora::find($request->exportadora_id);
         $productor          = Productor::find($request->productor_id);
         $campo              = ProductorCampo::find($request->campo_id);
         $especie            = Especie::find($request->especie_id);
         $variedad           = Variedad::find($request->variedad_id);



        //Códigos
        $CodEspecie           = Str::of($especie->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedad->nombre)->substr(0, 1);

        $procesos->proceso                   = $request->proceso;
        $procesos->exportadora               = $exportadora->nombre;
        $procesos->exportadora_id            = $exportadora->id;
        $procesos->productor                 = $productor->razon_social;
        $procesos->productor_id              = $productor->id;
        $procesos->campo_id                  = $campo->id;
        $procesos->campo                     = $campo->nombre;
        $procesos->csg                       = $campo->csg;
        $procesos->especie                   = $especie->nombre;
        $procesos->especie_id                = $especie->id;
        $procesos->variedad                  = $variedad->nombre;
        $procesos->variedad_id               = $variedad->id;
        $procesos->fecha_proceso             = $request->fecha_proceso;
        $procesos->planta                    = $request->planta;
        $procesos->estado                    = $request->estado;
        $procesos->inspector                 = $request->inspector;
        $procesos->turno                     = $request->turno;
        $procesos->observaciones             = $request->observaciones;
        $procesos->save();

        $procesoFind    = NuecesEnsacado::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->save();



        //Muestra
       NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)
        ->update([
            "proceso"                    => $procesos->proceso,
            "codigo"                     => $procesoFind->codigo,
            "exportadora"                => $procesos->exportadora,
            "exportadora_id"             => $procesos->exportadora_id,
            "productor"                  => $procesos->productor,
            "productor_id"               => $procesos->productor_id,
            "campo_id"                   => $procesos->campo_id,
            "campo"                      => $procesos->campo,
            "csg"                        => $procesos->csg,
            "temporada"                  => $procesos->temporada,
            "especie"                    => $procesos->especie,
            "especie_id"                 => $procesos->especie_id,
            "variedad"                   => $procesos->variedad,
            "variedad_id"                => $procesos->variedad_id,
            "fecha_proceso"              => $procesos->fecha_proceso,
            "planta"                     => $procesos->planta,
        ]);

        //Embalaje
        NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)
        ->update([
            "proceso"                    => $procesos->proceso,
            "codigo"                     => $procesoFind->codigo,
            "exportadora"                => $procesos->exportadora,
            "exportadora_id"             => $procesos->exportadora_id,
            "productor"                  => $procesos->productor,
            "productor_id"               => $procesos->productor_id,
            "campo_id"                   => $procesos->campo_id,
            "campo"                      => $procesos->campo,
            "csg"                        => $procesos->csg,
            "temporada"                  => $procesos->temporada,
            "especie"                    => $procesos->especie,
            "especie_id"                 => $procesos->especie_id,
            "variedad"                   => $procesos->variedad,
            "variedad_id"                => $procesos->variedad_id,
            "fecha_proceso"              => $procesos->fecha_proceso,
            "planta"                     => $procesos->planta,
        ]);

        //Descarte
        NuecesEnsacadoDescarte::where('proceso_id', $procesos->id)
        ->update([
            "proceso"                    => $procesos->proceso,
            "codigo"                     => $procesoFind->codigo,
            "exportadora"                => $procesos->exportadora,
            "exportadora_id"             => $procesos->exportadora_id,
            "productor"                  => $procesos->productor,
            "productor_id"               => $procesos->productor_id,
            "campo_id"                   => $procesos->campo_id,
            "campo"                      => $procesos->campo,
            "csg"                        => $procesos->csg,
            "temporada"                  => $procesos->temporada,
            "especie"                    => $procesos->especie,
            "especie_id"                 => $procesos->especie_id,
            "variedad"                   => $procesos->variedad,
            "variedad_id"                => $procesos->variedad_id,
            "fecha_proceso"              => $procesos->fecha_proceso,
            "planta"                     => $procesos->planta,
        ]);




        return back()
            ->with('Update-registro', 'ok');
    }






    //DELETE
    public function Delete($id)
    {


        $imagenes        =  NuecesEnsacadoImagen::where('proceso_id', $id)->get();
        $descarteImg     =  NuecesEnsacadoDescarteImagen::where('proceso_id', $id)->get();

        foreach ($imagenes as $delete) {
            $imagenesDelete = NuecesEnsacadoImagen::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }

         foreach ($descarteImg as $delete){
            $desImagenesDelete = NuecesEnsacadoDescarteImagen::where('id', $delete->id)->first();

            if(Storage::delete($desImagenesDelete->imagenes)){
                $desImagenesDelete->delete();
            }

         }


        $procesos  = DB::table('nueces_ensacados')->where('id', $id)->Delete();
        //  $procesos->delete();



        return back()
            ->with('Delete-registro', 'ok');
    }























    //****************************************EMBALAJE************************************************** */
    public function Embalaje($id, $muestra)
    {



        $procesos           = NuecesEnsacado::find($id);
        $embalajes          = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajeSelect     = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajesData      = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = NuecesEnsacadoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();


        $imagenes           = NuecesEnsacadoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenCount        = NuecesEnsacadoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        $pesosEnvasesCount  = NuecesEnsacadoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $pesosEnvases       = NuecesEnsacadoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $porcentPesosEnv    = NuecesEnsacadoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');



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




        //Calibres
        $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->count();
        if($CalibresVariedad > 0){
            $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->get();
        } else {
            $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();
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





        //DEFECTOS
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




            $AllDefectosSemillas = $DefectsChunkSemillas->sortDesc()->all();







        return view('Nueces.Ensacado.Embalaje')
            ->with('procesos', $procesos)
            ->with('embalajes', $embalajes)
            ->with('embalajeSelect', $embalajeSelect)
            ->with('embalajesData', $embalajesData)
            ->with('hora', $hora)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('calibres', $calibres)
            ->with('normasCalidad', $normasCalidad)
            ->with('normasCalidadCount', $normasCalidadCount)
           //Porcentajes Notas Calidad
           ->with('PorACalidad', $PorACalidad)
           ->with('PorBCalidad', $PorBCalidad)
           ->with('PorCCalidad', $PorCCalidad)
           //Criticals points
           ->with('nombreInglesDefectos', $nombreInglesDefectos)
           ->with('DefectsCriticalPoints', $DefectsCriticalPoints)
           ->with('AllDefectos', $AllDefectos)
            //Pesos Envases
            ->with('pesosEnvasesCount', $pesosEnvasesCount)
            ->with('pesosEnvases', $pesosEnvases)
            ->with('porcentPesosEnv', $porcentPesosEnv)
            //ANALISIS SEMILLAS
            ->with('analisisSemillasGet', $analisisSemillasGet)
            ->with('analisisSemillasCount', $analisisSemillasCount)
            ->with('resumenAnalisisSemilla', $resumenAnalisisSemilla)
            ->with('AllDefectosSemillas', $AllDefectosSemillas);




    }








    //********************EMBALAJES*******************/
    //GUARDAR NUEVO EMBALAJE
    public function EmbalajeSave(Request $request, $id)
    {


        $procesos      = NuecesEnsacado::find($id);
        $embalaje      = ExportadoraEmbalaje::find($request->embalaje_id);



        $lastIdEmb          = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->latest()->first();
        $embalajeExist      = NuecesEnsacadoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->count();



        if($embalajeExist > 0){

            return back()
                ->with('ValidacionEmbalaje', 'ok');

        } else{

            $embalajes = new NuecesEnsacadoEmbalaje();

            //Info General
            $embalajes->proceso                  = $procesos->proceso;
            $embalajes->codigo                   = $procesos->codigo;
            $embalajes->exportadora              = $procesos->exportadora;
            $embalajes->exportadora_id           = $procesos->exportadora_id;
            $embalajes->productor                = $procesos->productor;
            $embalajes->productor_id             = $procesos->productor_id;
            $embalajes->campo_id                 = $procesos->campo_id;
            $embalajes->campo                    = $procesos->campo;
            $embalajes->csg                      = $procesos->csg;
            $embalajes->temporada                = $procesos->temporada;
            $embalajes->especie                  = $procesos->especie;
            $embalajes->especie_id               = $procesos->especie_id;
            $embalajes->variedad                 = $procesos->variedad;
            $embalajes->variedad_id              = $procesos->variedad_id;
            $embalajes->fecha_proceso            = $procesos->fecha_proceso;
            $embalajes->planta                   = $procesos->planta;

            //Embalaje
            $embalajes->embalaje                 = $embalaje->embalaje;
            $embalajes->envase                   = $embalaje->envase;
            $embalajes->etiqueta                 = $embalaje->etiqueta;
            $embalajes->tipo                     = $embalaje->tipo;
            $embalajes->categoria                = $embalaje->categoria;
            $embalajes->numero                   = $lastIdEmb->numero+1;
            $embalajes->observaciones            = $request->observaciones;
            $embalajes->proceso_id               = $procesos->id;
            $embalajes->save();



            return redirect(url('Nueces/Ensacado/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
                ->with('Guardar-registro', 'ok');

        }


    }











    //UPDATE EMBALAJE
    public function EmbalajeUpdate(Request $request, $id)
    {

        $embalajeUso   = NuecesEnsacadoEmbalaje::find($id);
        $procesos      = NuecesEnsacado::find($embalajeUso->proceso_id);


        $embalaje      = ExportadoraEmbalaje::find($request->embalaje_id);


         //Embalaje
         $embalajeUso->embalaje                 = $embalaje->embalaje;
         $embalajeUso->envase                   = $embalaje->envase;
         $embalajeUso->etiqueta                 = $embalaje->etiqueta;
         $embalajeUso->tipo                     = $embalaje->tipo;
         $embalajeUso->categoria                = $embalaje->categoria;
         $embalajeUso->save();


         //Muestra
         NuecesEnsacadoMuestra::where('embalaje_id', $embalajeUso->id)
       ->update([
           "embalaje"                    => $embalajeUso->embalaje,
           "envase"                      => $embalajeUso->envase,
           "etiqueta"                    => $embalajeUso->etiqueta,
       ]);



         return back()
         ->with('Update-registro', 'ok');



    }







    //DELETE EMABALJE
    public function EmbalajeDelete($id)
    {

        $embalaje    = NuecesEnsacadoEmbalaje::find($id);


        if(NuecesEnsacadoEmbalaje::find($id)){

            //Eliminar Imágenes
            $imagenes    = NuecesEnsacadoImagen::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($imagenes as $img){
                $imagenesDelete = NuecesEnsacadoImagen::where('id', $img->id)->first();

                if(Storage::delete($imagenesDelete->imagenes)){

                    $imagenesDelete->delete();

                }
            }

            //Eliminar Muestras
            $muestras  = NuecesEnsacadoMuestra::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($muestras as $mues){
                $muestrasDelete = NuecesEnsacadoMuestra::where('id', $mues->id)->first();
                $muestrasDelete->delete();

            }


        }


        $embalaje->delete();


        return back()
            ->with('Delete-Toast', 'ok');
    }







}
