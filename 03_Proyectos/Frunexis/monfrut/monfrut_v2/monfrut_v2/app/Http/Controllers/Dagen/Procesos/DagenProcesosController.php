<?php

namespace App\Http\Controllers\Dagen\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Dagen\Procesos\DagenProceso;
use App\Models\Dagen\Procesos\DagenProcesoDescarte;
use App\Models\Dagen\Procesos\DagenProcesoDescarteImagen;
use App\Models\Dagen\Procesos\DagenProcesoEmbalaje;
use App\Models\Dagen\Procesos\DagenProcesoImagen;
use App\Models\Dagen\Procesos\DagenProcesoMuestra;
use App\Models\Dagen\Procesos\DagenProcesoPesoEnvases;
use App\Models\Data\Inspector;
use App\Models\Data\NormaCalidad;
use App\Models\Data\Planta;
use App\Models\Especies\Calibre;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmail;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;




class DagenProcesosController extends Controller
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
        $especies            = Especie::find(5);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();

        //Request
        $RequestExportadoras           = $request->exportadora_id;
        $RequestProductores            = $request->productor_id;
        $RequestCSG                    = $request->csg;
        $RequestVariedades             = $request->variedad_id;
        $RequestProcesos               = $request->proceso;
        $RequestCodigo                 = $request->codigo;




        $procesos   = DagenProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);





        return view('Dagen.Procesos.Index')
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



        $procesos = new DagenProceso();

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

        $procesoFind    = DagenProceso::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->save();




        $embalajes = new DagenProcesoEmbalaje();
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




        return redirect(url('Dagen/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
            ->with('Guardar-registro', 'ok');

    }








    //INFO
    public function Info($id)
    {

        $procesos            = DagenProceso::find($id);
        $embalajes           = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajesData       = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();

        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::find(5);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();

        $normasCalidad       = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount  = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();



        return view('Dagen.Procesos.Informacion')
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

         $procesos   = DagenProceso::find($id);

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

        $procesoFind    = DagenProceso::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->save();


        //Muestra
       DagenProcesoMuestra::where('proceso_id', $procesos->id)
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
        DagenProcesoEmbalaje::where('proceso_id', $procesos->id)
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
        DagenProcesoDescarte::where('proceso_id', $procesos->id)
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
         DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)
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

        $procesos        =  DagenProceso::find($id);
        $imagenes        =  DagenProcesoImagen::where('proceso_id', $id)->get();
        $descarteImg     =  DagenProcesoDescarteImagen::where('proceso_id', $id)->get();



        foreach ($imagenes as $delete) {
            $imagenesDelete = DagenProcesoImagen::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }

         foreach ($descarteImg as $delete){
            $desImagenesDelete = DagenProcesoDescarteImagen::where('id', $delete->id)->first();

            if(Storage::delete($desImagenesDelete->imagenes)){
                $desImagenesDelete->delete();
            }

         }


         DB::table('dagen_procesos')->where('id', $id)->Delete();
        //  $procesos->delete();



        return back()
            ->with('Delete-registro', 'ok');
    }























    //****************************************EMBALAJE************************************************** */
    public function Embalaje($id, $muestra)
    {



        $procesos           = DagenProceso::find($id);
        $embalajes          = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajeSelect     = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajesData      = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();


        $imagenes           = DagenProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenCount        = DagenProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        $pesosEnvasesCount  = DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $pesosEnvases       = DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $porcentPesosEnv    = DagenProcesoPesoEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');


        $Calibres          = Calibre::orderBy('numero_orden', 'asc')->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();

          //Grafico de Notas
          $MuestrasCount      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

          //Calidad
          $ACalidad           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
          $BCalidad           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
          $CCalidad           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

          //Condición
          $UnoCondicion       = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
          $DosCondicion       = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
          $TresCondicion      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
    $SinPLu                        = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
    $FondoVerde                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fondo_verde_porcent');
    $CuerudoSevero                 = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cuerudo_severo_porcent');
    $FaltaCubrimiento              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_cubrimiento_porcent');
    $Deformes                      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
    $FrutosDobles                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dobles_porcent');
    $Manchas                       = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
    $Roce                          = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('roce_porcent');
    $GolpeSol                      = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
    $Russet                        = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
    $HeridasCicatrizadas           = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_cicatrizadas_porcent');
    $BajoCalibre                   = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
    $SobreCalibre                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
    $CajasBajoPeso                 = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cajas_bajo_peso_porcent');
    $OtrosCalidad                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
    $SumCalidad                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



    //RESULTADOS CONDICION
    $AusenciaPedunculo             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ausencia_pedunculo_porcent');
    $Deshidratacion                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
    $DesgarroPeduncular            = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
    $FrutaBlanda                   = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fruta_blanda_porcent');
    $Sobremaduros                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_porcent');
    $GomaExterna                   = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('goma_externa_porcent');
    $GrietaCrecimiento             = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grieta_crecimiento_porcent');
    $HeridasAbiertas               = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_abierta_porcent');
    $Machucones                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
    $Partiduras                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_porcent');
    $SuturasAbiertas               = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_abierta_porcent');
    $Pudriciones                   = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
    $ResiduosQuimicos              = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
    $DanoInsectos                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
    $HombrosBlandos                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('hombros_blandos_porcent');
    $QuemadoSol                    = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('quemado_sol_porcent');
    $OtrosCondicion                = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
    $SumCondicion                  = DagenProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');




       $ConditionChunk = collect(
        [
            //CONDICION
            'Ausencia Pedúnculo'    => $AusenciaPedunculo,
            'Deshidratación'        => $Deshidratacion,
            'Desgarro Peduncular'   => $DesgarroPeduncular,
            'Fruta Blanda'          => $FrutaBlanda,
            'Sobremaduros'          => $Sobremaduros,
            'Goma Externa'          => $GomaExterna,
            'Grieta Crecimiento'    => $GrietaCrecimiento,
            'Heridas Abiertas'      => $HeridasAbiertas,
            'Machucones'            => $Machucones,
            'Partiduras'            => $Partiduras,
            'Suturas Abiertas'      => $SuturasAbiertas,
            'Pudriciones'           => $Pudriciones,
            'Residuos Químicos'     => $ResiduosQuimicos,
            'Daño Insectos'         => $DanoInsectos,
            'Hombros Blandos'       => $HombrosBlandos,
            'Quemado de Sol'        => $QuemadoSol,
            'Otros Condicion'       => $OtrosCondicion,

        ]
        );



        $QualityChunk = collect(
        [
            //CALIDAD
            'Fondo Verde'             => $FondoVerde,
            'Cuerudo Severo'          => $CuerudoSevero,
            'Falta de Cubrimiento'    => $FaltaCubrimiento,
            'Deformes'                => $Deformes,
            'Frutos Dobles'           => $FrutosDobles,
            'Manchas'                 => $Manchas,
            'Roce'                    => $Roce,
            'Golpe de Sol'            => $GolpeSol,
            'Russet'                  => $Russet,
            'Heridas Cicatrizadas'    => $HeridasCicatrizadas,
            'Bajo Calibre'            => $BajoCalibre,
            'Sobre Calibre'           => $SobreCalibre,
            'Otros Calidad'           => $OtrosCalidad,
        ]
        );


        $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);
        $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);

        $CalidadDefectos         = $QualityChunk->sortDesc()->all();
        $CondicionDefectos       = $ConditionChunk->sortDesc()->all();







        return view('Dagen.Procesos.Embalaje')
            ->with('procesos', $procesos)
            ->with('embalajes', $embalajes)
            ->with('embalajeSelect', $embalajeSelect)
            ->with('embalajesData', $embalajesData)
            ->with('hora', $hora)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('normasCalidad', $normasCalidad)
            ->with('normasCalidadCount', $normasCalidadCount)
            ->with('Calibres', $Calibres)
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


        $procesos      = DagenProceso::find($id);
        $embalaje      = ExportadoraEmbalaje::find($request->embalaje_id);



        $lastIdEmb          = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->latest()->first();
        $embalajeExist      = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->count();



        if($embalajeExist > 0){

            return back()
                ->with('ValidacionEmbalaje', 'ok');

        } else{

            $embalajes = new DagenProcesoEmbalaje();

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


            return redirect(url('Dagen/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
                ->with('Guardar-registro', 'ok');

        }


    }











    //UPDATE EMBALAJE
    public function EmbalajeUpdate(Request $request, $id)
    {

        $embalajeUso       = DagenProcesoEmbalaje::find($id);
        $procesos          = DagenProceso::find($embalajeUso->proceso_id);

        $embalaje          = ExportadoraEmbalaje::find($request->embalaje_id);

        $embalajeExist     = DagenProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->where('id', '!=', $embalajeUso->id)->count();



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
            DagenProcesoMuestra::where('embalaje_id', $embalajeUso->id)
            ->update([
                "embalaje"                    => $embalajeUso->embalaje,
                "etiqueta"                    => $request->etiqueta,
                "categoria"                   => $request->categoria,
            ]);


            //Pesos Envases
            DagenProcesoPesoEnvases::where('embalaje_id', $embalajeUso->id)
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

        $embalaje    = DagenProcesoEmbalaje::find($id);


        if(DagenProcesoEmbalaje::find($id)){

            //Eliminar Imágenes
            $imagenes    = DagenProcesoImagen::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($imagenes as $img){
                $imagenesDelete = DagenProcesoImagen::where('id', $img->id)->first();

                if(Storage::delete($imagenesDelete->imagenes)){

                    $imagenesDelete->delete();

                }
            }


            //Eliminar Muestras
            $muestras  = DagenProcesoMuestra::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($muestras as $mues){
                $muestrasDelete = DagenProcesoMuestra::where('id', $mues->id)->first();
                $muestrasDelete->delete();

            }


             //Eliminar Muestras Pesos
             $muestrasPesos  = DagenProcesoPesoEnvases::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

             foreach($muestrasPesos as $muesPes){
                 $muestrasPesosDelete = DagenProcesoPesoEnvases::where('id', $muesPes->id)->first();
                 $muestrasPesosDelete->delete();

             }



        }


        $embalaje->delete();


        return back()
            ->with('Delete-Toast', 'ok');
    }






}
