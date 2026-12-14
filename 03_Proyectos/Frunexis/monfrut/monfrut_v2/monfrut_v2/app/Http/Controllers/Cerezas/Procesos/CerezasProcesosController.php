<?php

namespace App\Http\Controllers\Cerezas\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Procesos\CerezasProceso;
use App\Models\Cerezas\Procesos\CerezasProcesoDescarte;
use App\Models\Cerezas\Procesos\CerezasProcesoDescarteImagen;
use App\Models\Cerezas\Procesos\CerezasProcesoEmbalaje;
use App\Models\Cerezas\Procesos\CerezasProcesoImagen;
use App\Models\Cerezas\Procesos\CerezasProcesoMuestra;
use App\Models\Cerezas\Procesos\CerezasProcesoPesosEnvase;
use App\Models\Data\Inspector;
use App\Models\Data\NormaCalidad;
use App\Models\Data\Planta;
use App\Models\Especies\Calibre;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;




class CerezasProcesosController extends Controller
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



        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::find(1);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();

        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;




        $procesos   = CerezasProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);





        return view('Cerezas.Procesos.Index')
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies)
            ->with('inspectores', $inspectores)
            ->with('productores', $productores)
            ->with('procesos', $procesos)
            ->with('variedades', $variedades)
            ->with('csgList', $csgList)
            ->with('plantas', $plantas);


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



        $procesos = new CerezasProceso();

        $procesos->temporada                 = $temporada->temporada;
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
        $procesos->inspector                 = $request->inspector;
        $procesos->turno                     = $request->turno;
        $procesos->planta                    = $request->planta;
        $procesos->estado                    = 'Activo';
        $procesos->estado_email              = '';
        $procesos->save();

        $procesoFind    = CerezasProceso::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->save();




        $embalajes = new CerezasProcesoEmbalaje();
        $embalajes->temporada                 = $procesos->temporada;
        $embalajes->proceso                   = $procesos->proceso;
        $embalajes->codigo                    = $procesoFind->codigo;
        $embalajes->exportadora               = $procesos->exportadora;
        $embalajes->exportadora_id            = $procesos->exportadora_id;
        $embalajes->productor                 = $procesos->productor;
        $embalajes->productor_id              = $procesos->productor_id;
        $embalajes->campo_id                  = $procesos->campo_id;
        $embalajes->campo                     = $procesos->campo;
        $embalajes->csg                       = $procesos->csg;
        $embalajes->especie                   = $procesos->especie;
        $embalajes->especie_id                = $procesos->especie_id;
        $embalajes->variedad                  = $procesos->variedad;
        $embalajes->variedad_id               = $procesos->variedad_id;
        $embalajes->fecha_proceso             = $procesos->fecha_proceso;
        $embalajes->turno                     = $procesos->turno;
        $embalajes->planta                    = $procesos->planta;

        //Embalaje
        $embalajes->embalaje_id              = $embalajeFind->id;
        $embalajes->embalaje                 = $embalajeFind->embalaje;
        $embalajes->envase                   = $embalajeFind->envase;
        $embalajes->categoria                = $request->categoria;
        $embalajes->etiqueta                 = $request->etiqueta;
        $embalajes->numero                   = '1';
        $embalajes->posee_plu                = $request->posee_plu;
        $embalajes->numero_plu               = $request->numero_plu;
        $embalajes->upc                      = $request->upc;
        $embalajes->observaciones            = $request->observaciones;
        $embalajes->proceso_id               = $procesos->id;
        $embalajes->save();




        return redirect(url('Cerezas/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
            ->with('Guardar-registro', 'ok');

    }








    //INFO
    public function Info($id)
    {

        $procesos            = CerezasProceso::find($id);
        $embalajes           = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajesData       = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();

        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::find(1);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();

        $normasCalidad       = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount  = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();



        return view('Cerezas.Procesos.Informacion')
            ->with('procesos', $procesos)
            ->with('exportadoras', $exportadoras)
            ->with('inspectores', $inspectores)
            ->with('embalajes', $embalajes)
            ->with('especies', $especies)
            ->with('productores', $productores)
            ->with('variedades', $variedades)
            ->with('csgList', $csgList)
            ->with('plantas', $plantas)
            ->with('embalajesData', $embalajesData)
            ->with('normasCalidad', $normasCalidad)
            ->with('normasCalidadCount', $normasCalidadCount);

    }







    //INFO UPDATE
    public function InfoUpdate(Request $request, $id)
    {

         $procesos   = CerezasProceso::find($id);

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
        $procesos->inspector                 = $request->inspector;
        $procesos->turno                     = $request->turno;
        $procesos->planta                    = $request->planta;
        $procesos->estado                    = $request->estado;
        $procesos->observaciones             = $request->observaciones;
        $procesos->save();

        $procesoFind    = CerezasProceso::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->save();


        //Muestra
       CerezasProcesoMuestra::where('proceso_id', $procesos->id)
        ->update([
            "temporada"                 => $procesos->temporada,
            "proceso"                   => $procesoFind->proceso,
            "codigo"                    => $procesos->codigo,
            "exportadora"               => $procesos->exportadora,
            "exportadora_id"            => $procesos->exportadora_id,
            "productor"                 => $procesos->productor,
            "productor_id"              => $procesos->productor_id,
            "campo_id"                  => $procesos->campo_id,
            "campo"                     => $procesos->campo,
            "csg"                       => $procesos->csg,
            "especie"                   => $procesos->especie,
            "especie_id"                => $procesos->especie_id,
            "variedad"                  => $procesos->variedad,
            "variedad_id"               => $procesos->variedad_id,
            "fecha_proceso"             => $procesos->fecha_proceso,
            "turno"                     => $procesos->turno,
            "planta"                    => $procesos->planta,
        ]);



        //Embalaje
        CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)
        ->update([
            "temporada"                 => $procesos->temporada,
            "proceso"                   => $procesoFind->proceso,
            "codigo"                    => $procesos->codigo,
            "exportadora"               => $procesos->exportadora,
            "exportadora_id"            => $procesos->exportadora_id,
            "productor"                 => $procesos->productor,
            "productor_id"              => $procesos->productor_id,
            "campo_id"                  => $procesos->campo_id,
            "campo"                     => $procesos->campo,
            "csg"                       => $procesos->csg,
            "especie"                   => $procesos->especie,
            "especie_id"                => $procesos->especie_id,
            "variedad"                  => $procesos->variedad,
            "variedad_id"               => $procesos->variedad_id,
            "fecha_proceso"             => $procesos->fecha_proceso,
            "turno"                     => $procesos->turno,
            "planta"                    => $procesos->planta,
        ]);

        //Descarte
        CerezasProcesoDescarte::where('proceso_id', $procesos->id)
        ->update([
            "temporada"                 => $procesos->temporada,
            "proceso"                   => $procesoFind->proceso,
            "codigo"                    => $procesos->codigo,
            "exportadora"               => $procesos->exportadora,
            "exportadora_id"            => $procesos->exportadora_id,
            "productor"                 => $procesos->productor,
            "productor_id"              => $procesos->productor_id,
            "campo_id"                  => $procesos->campo_id,
            "campo"                     => $procesos->campo,
            "csg"                       => $procesos->csg,
            "especie"                   => $procesos->especie,
            "especie_id"                => $procesos->especie_id,
            "variedad"                  => $procesos->variedad,
            "variedad_id"               => $procesos->variedad_id,
            "fecha_proceso"             => $procesos->fecha_proceso,
            "turno"                     => $procesos->turno,
            "planta"                    => $procesos->planta,
        ]);



         //Pesos Envases
         CerezasProcesoPesosEnvase::where('proceso_id', $procesos->id)
         ->update([
             "temporada"                 => $procesos->temporada,
             "proceso"                   => $procesoFind->proceso,
             "codigo"                    => $procesos->codigo,
             "exportadora"               => $procesos->exportadora,
             "exportadora_id"            => $procesos->exportadora_id,
             "productor"                 => $procesos->productor,
             "productor_id"              => $procesos->productor_id,
             "campo_id"                  => $procesos->campo_id,
             "campo"                     => $procesos->campo,
             "csg"                       => $procesos->csg,
             "especie"                   => $procesos->especie,
             "especie_id"                => $procesos->especie_id,
             "variedad"                  => $procesos->variedad,
             "variedad_id"               => $procesos->variedad_id,
             "fecha_proceso"             => $procesos->fecha_proceso,
             "turno"                     => $procesos->turno,
             "planta"                    => $procesos->planta,
         ]);





        return back()
            ->with('Update-registro', 'ok');
    }








    //DELETE
    public function Delete($id)
    {

        $procesos        =  CerezasProceso::find($id);
        $imagenes        =  CerezasProcesoImagen::where('proceso_id', $id)->get();
        $descarteImg     =  CerezasProcesoDescarteImagen::where('proceso_id', $id)->get();



        foreach ($imagenes as $delete) {
            $imagenesDelete = CerezasProcesoImagen::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }

         foreach ($descarteImg as $delete){
            $desImagenesDelete = CerezasProcesoDescarteImagen::where('id', $delete->id)->first();

            if(Storage::delete($desImagenesDelete->imagenes)){
                $desImagenesDelete->delete();
            }

         }


         DB::table('cerezas_procesos')->where('id', $id)->Delete();
        //  $procesos->delete();



        return back()
            ->with('Delete-registro', 'ok');
    }























    //****************************************EMBALAJE************************************************** */
    public function Embalaje($id, $muestra)
    {



        $procesos           = CerezasProceso::find($id);
        $embalajes          = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajeSelect     = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajesData      = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();


        $imagenes           = CerezasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenCount        = CerezasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        $pesosEnvasesCount  = CerezasProcesoPesosEnvase::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $pesosEnvases       = CerezasProcesoPesosEnvase::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $porcentPesosEnv    = CerezasProcesoPesosEnvase::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');


        $Calibres          = Calibre::orderBy('numero_orden', 'asc')->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();




          //Grafico de Notas
          $MuestrasCount      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

          //Calidad
          $ACalidad           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
          $BCalidad           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
          $CCalidad           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

          //Condición
          $UnoCondicion       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
          $DosCondicion       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
          $TresCondicion      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

          if($MuestrasCount > 0){

              $PorACalidad       = $ACalidad*100/$MuestrasCount;
              $PorBCalidad       = $BCalidad*100/$MuestrasCount;
              $PorCCalidad       = $CCalidad*100/$MuestrasCount;

              $PorUnoCondicion   = $UnoCondicion*100/$MuestrasCount;
              $PorDosCondicion   = $DosCondicion*100/$MuestrasCount;
              $PorTresCondicion  = $TresCondicion*100/$MuestrasCount;

          } else{

              $PorACalidad       = 0;
              $PorBCalidad       = 0;
              $PorCCalidad       = 0;

              $PorUnoCondicion   = 0;
              $PorDosCondicion   = 0;
              $PorTresCondicion  = 0;

          }







        //RESULTADOS CALIDAD
       $Manchas                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
       $FrutosDobles                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dobles_porcent');
       $HeridasCicatrizadas           = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cicatrizadas_porcent');
       $Russet                        = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
       $AusenciaPedicelo              = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ausencia_pedicelo_porcent');
       $GolpeSol                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
       $Deformes                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
       $SuturaCompleta                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_completa_porcent');
       $FaltaColor                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_color_porcent');
       $Precalibre                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('precalibre_porcent');
       $SobreCalibre                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
       $OtrosCalidad                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
       $SumCalidad                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



        //RESULTADOS CONDICION
       $DeshPedicelo                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_porcent');
       $DeshPediceloSevera            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_pedicelo_severa_porcent');
       $FrutosBlandos                 = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('blandos_porcent');
       $Machucones                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
       $PartiduraLongitudinal         = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partiduras_longitudinal_porcent');
       $PartiduraMediaLuna            = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_media_luna_porcent');
       $PartiduraApical               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_apical_porcent');
       $Pitting                       = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pitting_porcent');
       $DeshFrutos                    = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
       $Pudriciones                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
       $HeridasAbiertas               = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
       $DanoPajaros                   = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_pajaros_porcent');
       $DanoInsectos                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
       $Residuos                      = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_porcent');
       $PresenciaInsectos             = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insectos_porcent');
       $OtrosCondicion                = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
       $SumCondicion                  = CerezasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');




       $ConditionChunk = collect(
        [
            //CONDICION
            'Desh. de Pedicelo'         => $DeshPedicelo,
            'Desh. Pedicelo Severa'     => $DeshPediceloSevera,
            'Frutos Blandos'            => $FrutosBlandos,
            'Machucones'                => $Machucones,
            'Partidura Longitudinal'    => $PartiduraLongitudinal,
            'Partidura Media Luna'      => $PartiduraMediaLuna,
            'Partidura Apical'          => $PartiduraApical,
            'Pitting'                   => $Pitting,
            'Desh. Frutos'              => $DeshFrutos,
            'Pudriciones'               => $Pudriciones,
            'Heridas Abiertas'          => $HeridasAbiertas,
            'Daño por Pajaros'          => $DanoPajaros,
            'Daño por Insectos'         => $DanoInsectos,
            'Residuos'                  => $Residuos,
            'Presencia de Insectos'     => $PresenciaInsectos,
            'Otros Condicion'           => $OtrosCondicion,

        ]
        );
        // $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);



        $QualityChunk = collect(
        [
            //CALIDAD
            'Manchas'                 => $Manchas,
            'Frutos Dobles'           => $FrutosDobles,
            'Heridas Cicatrizadas'    => $HeridasCicatrizadas,
            'Russet'                  => $Russet,
            'Ausencia de Pedicelo'    => $AusenciaPedicelo,
            'Golpe de Sol'            => $GolpeSol,
            'Deformes'                => $Deformes,
            'Sutura Completa'         => $SuturaCompleta,
            'Falta de Color'          => $FaltaColor,
            'Precalibre'              => $Precalibre,
            'Sobre Calibre'           => $SobreCalibre,
            'Otros Calidad'           => $OtrosCalidad,
        ]
        );
        // $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);


        $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);
        $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);

        $CalidadDefectos         = $QualityChunk->sortDesc()->all();
        $CondicionDefectos       = $ConditionChunk->sortDesc()->all();







        return view('Cerezas.Procesos.Embalaje')
            ->with('procesos', $procesos)
            ->with('embalajes', $embalajes)
            ->with('embalajeSelect', $embalajeSelect)
            ->with('embalajesData', $embalajesData)
            ->with('hora', $hora)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('Calibres', $Calibres)
            ->with('normasCalidad', $normasCalidad)
            ->with('normasCalidadCount', $normasCalidadCount)
            //Porcentajes Notas Calidad
            ->with('PorACalidad', $PorACalidad)
            ->with('PorBCalidad', $PorBCalidad)
            ->with('PorCCalidad', $PorCCalidad)
            ->with('PorUnoCondicion', $PorUnoCondicion)
            ->with('PorDosCondicion', $PorDosCondicion)
            ->with('PorTresCondicion', $PorTresCondicion)
             //Puntos Criticos
             ->with('QualityCriticalPoints', $QualityCriticalPoints)
             ->with('ConditionCriticalPoints', $ConditionCriticalPoints)
             ->with('CalidadDefectos', $CalidadDefectos)
             ->with('CondicionDefectos', $CondicionDefectos)
             //Pesos Envases
             ->with('pesosEnvasesCount', $pesosEnvasesCount)
             ->with('pesosEnvases', $pesosEnvases)
             ->with('porcentPesosEnv', $porcentPesosEnv);

    }








    //********************EMBALAJES*******************/
    //GUARDAR NUEVO EMBALAJE
    public function EmbalajeSave(Request $request, $id)
    {


        $procesos      = CerezasProceso::find($id);
        $embalaje      = ExportadoraEmbalaje::find($request->embalaje_id);



        $lastIdEmb          = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->latest()->first();
        $embalajeExist      = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->count();



        if($embalajeExist > 0){

            return back()
                ->with('ValidacionEmbalaje', 'ok');

        } else{

            $embalajes = new CerezasProcesoEmbalaje();

            //Info General
            $embalajes->temporada                 = $procesos->temporada;
            $embalajes->proceso                   = $procesos->proceso;
            $embalajes->codigo                    = $procesos->codigo;
            $embalajes->exportadora               = $procesos->exportadora;
            $embalajes->exportadora_id            = $procesos->exportadora_id;
            $embalajes->productor                 = $procesos->productor;
            $embalajes->productor_id              = $procesos->productor_id;
            $embalajes->campo_id                  = $procesos->campo_id;
            $embalajes->campo                     = $procesos->campo;
            $embalajes->csg                       = $procesos->csg;
            $embalajes->especie                   = $procesos->especie;
            $embalajes->especie_id                = $procesos->especie_id;
            $embalajes->variedad                  = $procesos->variedad;
            $embalajes->variedad_id               = $procesos->variedad_id;
            $embalajes->fecha_proceso             = $procesos->fecha_proceso;
            $embalajes->turno                     = $procesos->turno;
            $embalajes->planta                    = $procesos->planta;

             //Embalaje
            $embalajes->embalaje_id              = $embalaje->id;
            $embalajes->embalaje                 = $embalaje->embalaje;
            $embalajes->envase                   = $embalaje->envase;
            $embalajes->categoria                = $request->categoria;
            $embalajes->etiqueta                 = $request->etiqueta;
            $embalajes->numero                   = $lastIdEmb->numero+1;
            $embalajes->posee_plu                = $request->posee_plu;
            $embalajes->numero_plu               = $request->numero_plu;
            $embalajes->upc                      = $request->upc;
            $embalajes->observaciones            = $request->observaciones;
            $embalajes->proceso_id               = $procesos->id;
            $embalajes->save();


            return redirect(url('Cerezas/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
                ->with('Guardar-registro', 'ok');

        }


    }











    //UPDATE EMBALAJE
    public function EmbalajeUpdate(Request $request, $id)
    {

        $embalajeUso       = CerezasProcesoEmbalaje::find($id);
        $procesos          = CerezasProceso::find($embalajeUso->proceso_id);

        $embalaje          = ExportadoraEmbalaje::find($request->embalaje_id);

        $embalajeExist     = CerezasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->where('id', '!=', $embalajeUso->id)->count();



        if($embalajeExist > 0){

            return back()
                ->with('ValidacionEmbalaje', 'ok');

        } else {

            //Embalaje
            $embalajeUso->embalaje_id              = $embalaje->id;
            $embalajeUso->embalaje                 = $embalaje->embalaje;
            $embalajeUso->envase                   = $embalaje->envase;

            $embalajeUso->categoria                = $request->categoria;
            $embalajeUso->etiqueta                 = $request->etiqueta;
            $embalajeUso->posee_plu                = $request->posee_plu;
            $embalajeUso->numero_plu               = $request->numero_plu;
            $embalajeUso->upc                      = $request->upc;
            $embalajeUso->proceso_id               = $procesos->id;
            $embalajeUso->save();

            //Muestra
            CerezasProcesoMuestra::where('embalaje_id', $embalajeUso->id)
            ->update([
                "embalaje"                    => $embalajeUso->embalaje,
                "etiqueta"                    => $request->etiqueta,
                "categoria"                   => $request->categoria,
            ]);


            //Pesos Envases
            CerezasProcesoPesosEnvase::where('embalaje_id', $embalajeUso->id)
            ->update([
                "embalaje"                    => $embalajeUso->embalaje,
                "envase"                      => $embalajeUso->envase,
                "categoria"                   => $request->categoria,
                "etiqueta"                    => $request->etiqueta,
            ]);



            return back()
                ->with('Update-registro', 'ok');

        }



    }







    //DELETE EMABALJE
    public function EmbalajeDelete($id)
    {

        $embalaje    = CerezasProcesoEmbalaje::find($id);


        if(CerezasProcesoEmbalaje::find($id)){

            //Eliminar Imágenes
            $imagenes    = CerezasProcesoImagen::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($imagenes as $img){
                $imagenesDelete = CerezasProcesoImagen::where('id', $img->id)->first();

                if(Storage::delete($imagenesDelete->imagenes)){

                    $imagenesDelete->delete();

                }
            }


            //Eliminar Muestras
            $muestras  = CerezasProcesoMuestra::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($muestras as $mues){
                $muestrasDelete = CerezasProcesoMuestra::where('id', $mues->id)->first();
                $muestrasDelete->delete();

            }


             //Eliminar Muestras Pesos
             $muestrasPesos  = CerezasProcesoPesosEnvase::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

             foreach($muestrasPesos as $muesPes){
                 $muestrasPesosDelete = CerezasProcesoPesosEnvase::where('id', $muesPes->id)->first();
                 $muestrasPesosDelete->delete();

             }



        }


        $embalaje->delete();


        return back()
            ->with('Delete-Toast', 'ok');
    }








}
