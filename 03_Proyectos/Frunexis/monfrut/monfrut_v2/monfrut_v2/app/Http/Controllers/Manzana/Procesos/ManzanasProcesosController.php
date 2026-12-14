<?php

namespace App\Http\Controllers\Manzana\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Data\NormaCalidad;
use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Manzana\Procesos\ManzanaProceso;
use App\Models\Manzana\Procesos\ManzanaProcesoDescarte;
use App\Models\Manzana\Procesos\ManzanaProcesoDescarteImagen;
use App\Models\Manzana\Procesos\ManzanaProcesoEmbalaje;
use App\Models\Manzana\Procesos\ManzanaProcesoImagen;
use App\Models\Manzana\Procesos\ManzanaProcesoMuestra;
use App\Models\Manzana\Procesos\ManzanaProcesoPesosEnvases;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;




class ManzanasProcesosController extends Controller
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
        $especies            = Especie::find(6);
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




        $procesos   = ManzanaProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);





        return view('Manzana.Procesos.Index')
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



        $procesos = new ManzanaProceso();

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

        $procesoFind    = ManzanaProceso::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->save();




        $embalajes = new ManzanaProcesoEmbalaje();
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




        return redirect(url('Manzanas/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
            ->with('Guardar-registro', 'ok');

    }








    //INFO
    public function Info($id)
    {

        $procesos            = ManzanaProceso::find($id);
        $embalajes           = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajesData       = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();

        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::find(6);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();

        $normasCalidad       = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount  = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();



        return view('Manzana.Procesos.Informacion')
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

          //Temporada
          $temporada          = UsoTemporada::find(1);

          if($request->start_date == ""){
             $fromDate           = $temporada->fecha_inicio;
             $toDate             = $temporada->fecha_termino;
          } else {
             $fromDate           = $request->start_date;
             $toDate             = $request->end_date;
          }



         $procesos   = ManzanaProceso::find($id);

        //Find
        $exportadora        = Exportadora::find($request->exportadora_id);
        $productor          = Productor::find($request->productor_id);
        $campo              = ProductorCampo::find($request->campo_id);
        $especie            = Especie::find($request->especie_id);
        $variedad           = Variedad::find($request->variedad_id);

        $procesoExist       = ManzanaProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])->where('proceso', $request->proceso)->where('turno', $request->turno)->where('id', '!=', $procesos->id)->count();

        if($request->proceso != "" && $procesoExist > 0){

            return back()
                ->with('ValidacionProceso', 'ok');

        } else {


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

            $procesoFind    = ManzanaProceso::find($procesos->id);
            $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
            $procesoFind->save();


        //Muestra
        ManzanaProcesoMuestra::where('proceso_id', $procesos->id)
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
                "planta"                    => $procesos->planta,
            ]);


            //Embalaje
            ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)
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
                "planta"                    => $procesos->planta,
            ]);

            //Descarte
            ManzanaProcesoDescarte::where('proceso_id', $procesos->id)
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
                "planta"                    => $procesos->planta,
            ]);



            //Pesos Envases
            ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)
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
                "planta"                    => $procesos->planta,
            ]);





            return back()
                ->with('Update-registro', 'ok');



        }


    }








    //DELETE
    public function Delete($id)
    {

        $procesos        =  ManzanaProceso::find($id);
        $imagenes        =  ManzanaProcesoImagen::where('proceso_id', $id)->get();
        $descarteImg     =  ManzanaProcesoDescarteImagen::where('proceso_id', $id)->get();



        foreach ($imagenes as $delete) {
            $imagenesDelete = ManzanaProcesoImagen::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }

         foreach ($descarteImg as $delete){
            $desImagenesDelete = ManzanaProcesoDescarteImagen::where('id', $delete->id)->first();

            if(Storage::delete($desImagenesDelete->imagenes)){
                $desImagenesDelete->delete();
            }

         }


        //  DB::table('carozos_procesos')->where('id', $id)->Delete();
         $procesos->delete();



        return back()
            ->with('Delete-registro', 'ok');
    }























    //****************************************EMBALAJE************************************************** */
    public function Embalaje($id, $muestra)
    {



        $procesos           = ManzanaProceso::find($id);
        $embalajes          = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajeSelect     = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajesData      = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();


        $imagenes           = ManzanaProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenCount        = ManzanaProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        $pesosEnvasesCount  = ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $pesosEnvases       = ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $porcentPesosEnv    = ManzanaProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');



           //Calibres
           $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->count();
           if($CalibresVariedad > 0){
               $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->get();
           } else {
               $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();
           }



          //Grafico de Notas
          $MuestrasCount      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

          //Calidad
          $ACalidad           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
          $BCalidad           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
          $CCalidad           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

          //Condición
          $UnoCondicion       = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
          $DosCondicion       = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
          $TresCondicion      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
        $SinPLu                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
        $ColorBlanca                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('coloracion_blanca_porcent');
        $ColorRojiza                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('coloracion_rojiza_porcent');
        $Corcho                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('corcho_porcent');
        $DanoGranizo                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_granizo_porcent');
        $DanoHelada                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_helada_porcent');
        $FaltaColor                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_color_porcent');
        $Deformes                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $GolpeSol                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Infiltracion                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('infiltracion_porcent');
        $Manchas                     = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
        $BajoCalibre                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
        $SobreCalibre                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $Ramaleo                     = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ramaleo_porcent');
        $Roce                        = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('roce_porcent');
        $RussetPeduncular            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_peduncular');
        $RussetSuperficial           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_superficial');
        $Venturia                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('venturia_porcent');
        $CruceCategoria              = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cruce_categoria_porcent');
        $OtrosCalidad                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCondicion                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



        //RESULTADOS CONDICION
        $BitterPit                      = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bitter_pit_porcent');
        $ChanchitoBlanco                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('chanchito_blanco_porcent');
        $CorazonAcuoso                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('corazon_acuoso_porcent');
        $CorazonMohoso                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('corazon_mohoso_porcent');
        $DanoPolilla                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_polilla_porcent');
        $DesgarroPeduncular             = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
        $DeshidratacionFruto            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_fruto_porcent');
        $EscaldadoSuperficial           = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('escaldado_superficial_porcent');
        $EscamaSanJose                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('escama_san_jose_porcent');
        $GrietasChecking                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grietas_checking_porcent');
        $GrietasCracking                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grietas_cracking_porcent');
        $GrietasFlecking                = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grietas_flecking_porcent');
        $HeridaPeduncular               = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_peduncular_porcent');
        $HeridaAbierta                  = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_abierta_porcent');
        $HeridaCicatrizada              = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_cicatrizada_porcent');
        $Machucon                       = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucon_porcent');
        $Lenticelosis                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('lenticelosis_porcent');
        $PardeamientoInterno            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pardeamiento_interno_porcent');
        $PartiduraPeduncular            = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_peduncular_porcent');
        $Pudriciones                    = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
        $PulgonLanigero                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pulgon_lanigero_porcent');
        $QuemaduraSol                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('quemadura_sol_porcent');
        $ResiduosQuimicos               = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
        $Sobremadurez                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_porcent');
        $DanoTijera                     = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_tijera_porcent');
        $PartiduraCalicinal             = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partidura_calicinal_porcent');
        $OtrosCondicion                 = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
        $SumCondicion                   = ManzanaProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');




        $ConditionChunk = collect(
            [
                //CONDICION
                'Bitter Pit'             => $BitterPit,
                'Chanchito Blanco'       => $ChanchitoBlanco,
                'Corazon Acuoso'         => $CorazonAcuoso,
                'Corazon Mohoso'         => $CorazonMohoso,
                'Dano Polilla'           => $DanoPolilla,
                'Desgarro Peduncular'    => $DesgarroPeduncular,
                'Deshidratacion Fruto'   => $DeshidratacionFruto,
                'Escaldado Superficial'  => $EscaldadoSuperficial,
                'Escama San Jose'        => $EscamaSanJose,
                'Grietas Checking'       => $GrietasChecking,
                'Grietas Cracking'       => $GrietasCracking,
                'Grietas Flecking'       => $GrietasFlecking,
                'Herida Peduncular'      => $HeridaPeduncular,
                'Herida Abierta'         => $HeridaAbierta,
                'Herida Cicatrizada'     => $HeridaCicatrizada,
                'Machucon'               => $Machucon,
                'Lenticelosis'           => $Lenticelosis,
                'Pardeamiento Interno'   => $PardeamientoInterno,
                'Partidura Peduncular'   => $PartiduraPeduncular,
                'Pudriciones'            => $Pudriciones,
                'Pulgon Lanigero'        => $PulgonLanigero,
                'Quemadura de Sol'       => $QuemaduraSol,
                'Residuos Quimicos'      => $ResiduosQuimicos,
                'Sobremadurez'           => $Sobremadurez,
                'Dano Tijera'            => $DanoTijera,
                'Partidura Calicinal'    => $PartiduraCalicinal,
                'Otros Condicion'        => $OtrosCondicion,

            ]
            );



            $QualityChunk = collect(
            [
                //CALIDAD
                'Coloracion Blanca'      => $ColorBlanca,
                'Coloracion Rojiza'      => $ColorRojiza,
                'Corcho'                 => $Corcho,
                'Dano por Granizo'       => $DanoGranizo,
                'Dano por Helada'        => $DanoHelada,
                'Falta de Color'         => $FaltaColor,
                'Manchas'                => $Manchas,
                'Deformes'               => $Deformes,
                'Golpe de Sol'           => $GolpeSol,
                'Infiltracion'           => $Infiltracion,
                'Bajo Calibre'           => $BajoCalibre,
                'Sobre Calibre'          => $SobreCalibre,
                'Ramaleo'                => $Ramaleo,
                'Roce'                   => $Roce,
                'Russet Peduncular'      => $RussetPeduncular,
                'Russet Superficial'     => $RussetSuperficial,
                'Venturia'               => $Venturia,
                'Cruce de Categoria'     => $CruceCategoria,
                'Otros Calidad'          => $OtrosCalidad,
            ]
            );


            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();







        return view('Manzana.Procesos.Embalaje')
            ->with('procesos', $procesos)
            ->with('embalajes', $embalajes)
            ->with('calibres', $calibres)
            ->with('embalajeSelect', $embalajeSelect)
            ->with('embalajesData', $embalajesData)
            ->with('hora', $hora)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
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


        $procesos      = ManzanaProceso::find($id);
        $embalaje      = ExportadoraEmbalaje::find($request->embalaje_id);



        $lastIdEmb          = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->latest()->first();
        $embalajeExist      = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->count();



        if($embalajeExist > 0){

            return back()
                ->with('ValidacionEmbalaje', 'ok');

        } else{

            $embalajes = new ManzanaProcesoEmbalaje();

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


            return redirect(url('Manzanas/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
                ->with('Guardar-registro', 'ok');

        }


    }











    //UPDATE EMBALAJE
    public function EmbalajeUpdate(Request $request, $id)
    {

        $embalajeUso       = ManzanaProcesoEmbalaje::find($id);
        $procesos          = ManzanaProceso::find($embalajeUso->proceso_id);

        $embalaje          = ExportadoraEmbalaje::find($request->embalaje_id);

        $embalajeExist     = ManzanaProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->where('id', '!=', $embalajeUso->id)->count();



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
            ManzanaProcesoMuestra::where('embalaje_id', $embalajeUso->id)
            ->update([
                "embalaje"                    => $embalajeUso->embalaje,
                "etiqueta"                    => $request->etiqueta,
                "categoria"                   => $request->categoria,
            ]);


            //Pesos Envases
            ManzanaProcesoPesosEnvases::where('embalaje_id', $embalajeUso->id)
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

        $embalaje    = ManzanaProcesoEmbalaje::find($id);


        if(ManzanaProcesoEmbalaje::find($id)){

            //Eliminar Imágenes
            $imagenes    = ManzanaProcesoImagen::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($imagenes as $img){
                $imagenesDelete = ManzanaProcesoImagen::where('id', $img->id)->first();

                if(Storage::delete($imagenesDelete->imagenes)){

                    $imagenesDelete->delete();

                }
            }


            //Eliminar Muestras
            $muestras  = ManzanaProcesoMuestra::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($muestras as $mues){
                $muestrasDelete = ManzanaProcesoMuestra::where('id', $mues->id)->first();
                $muestrasDelete->delete();

            }


             //Eliminar Muestras Pesos
             $muestrasPesos  = ManzanaProcesoPesosEnvases::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

             foreach($muestrasPesos as $muesPes){
                 $muestrasPesosDelete = ManzanaProcesoPesosEnvases::where('id', $muesPes->id)->first();
                 $muestrasPesosDelete->delete();

             }



        }


        $embalaje->delete();


        return back()
            ->with('Delete-Toast', 'ok');
    }





}
