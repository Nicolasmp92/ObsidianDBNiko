<?php

namespace App\Http\Controllers\Peras\Procesos;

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
use App\Models\Peras\Procesos\PerasProceso;
use App\Models\Peras\Procesos\PerasProcesoDescarte;
use App\Models\Peras\Procesos\PerasProcesoDescarteImagen;
use App\Models\Peras\Procesos\PerasProcesoEmbalaje;
use App\Models\Peras\Procesos\PerasProcesoEvaluacionCalibre;
use App\Models\Peras\Procesos\PerasProcesoImagen;
use App\Models\Peras\Procesos\PerasProcesoMuestra;
use App\Models\Peras\Procesos\PerasProcesoPesosEnvases;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;




class PerasProcesosController extends Controller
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
        $especies            = Especie::find(7);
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




        $procesos   = PerasProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);





        return view('Peras.Procesos.Index')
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



        $procesos = new PerasProceso();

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

        $procesoFind    = PerasProceso::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->url                       = Str::uuid().'-'.$procesoFind->id;
        $procesoFind->save();




        $embalajes = new PerasProcesoEmbalaje();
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




        return redirect(url('Peras/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
            ->with('Guardar-registro', 'ok');

    }








    //INFO
    public function Info($id)
    {

        $procesos            = PerasProceso::find($id);
        $embalajes           = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajesData       = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();

        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::find(7);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();

        $normasCalidad       = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount  = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();



        return view('Peras.Procesos.Informacion')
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

         $procesos   = PerasProceso::find($id);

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

        $procesoFind    = PerasProceso::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->save();


        //Muestra
       PerasProcesoMuestra::where('proceso_id', $procesos->id)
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
        PerasProcesoEmbalaje::where('proceso_id', $procesos->id)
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
        PerasProcesoDescarte::where('proceso_id', $procesos->id)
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
         PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)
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



         //Calibres
         PerasProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)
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

        $procesos        =  PerasProceso::find($id);
        $imagenes        =  PerasProcesoImagen::where('proceso_id', $id)->get();
        $descarteImg     =  PerasProcesoDescarteImagen::where('proceso_id', $id)->get();



        foreach ($imagenes as $delete) {
            $imagenesDelete = PerasProcesoImagen::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }

         foreach ($descarteImg as $delete){
            $desImagenesDelete = PerasProcesoDescarteImagen::where('id', $delete->id)->first();

            if(Storage::delete($desImagenesDelete->imagenes)){
                $desImagenesDelete->delete();
            }

         }


         DB::table('peras_procesos')->where('id', $id)->Delete();
        //  $procesos->delete();



        return back()
            ->with('Delete-registro', 'ok');
    }























    //****************************************EMBALAJE************************************************** */
    public function Embalaje($id, $muestra)
    {



        $procesos           = PerasProceso::find($id);
        $embalajes          = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajeSelect     = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajesData      = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();


        $imagenes           = PerasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenCount        = PerasProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        $pesosEnvasesCount  = PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $pesosEnvases       = PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $porcentPesosEnv    = PerasProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');


          //Calibres
          $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->count();
          if($CalibresVariedad > 0){
              $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->get();
          } else {
              $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();
          }



          //Grafico de Notas
          $MuestrasCount      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

          //Calidad
          $ACalidad           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
          $BCalidad           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
          $CCalidad           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

          //Condición
          $UnoCondicion       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
          $DosCondicion       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
          $TresCondicion      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
        $SinPLu                        = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
        $ConPLu                        = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('con_plu_porcent');
        $BajoCalibre                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
        $SobreCalibre                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
        $FondoAmarillo                 = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fondo_amarillo_porcent');
        $FaltaCubrimiento              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_cubrimiento_porcent');
        $Manchas                       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_porcent');
        $Roce                          = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('roce_porcent');
        $Russet                        = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
        $ColoracionSevera              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('coloracion_severa_porcent');
        $Descalibre                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('descalibre_porcent');
        $GolpeSol                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
        $Ramaleo                       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('ramaleo_porcent');
        $Deformes                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
        $HeridaCicatrizada             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_cicatrizada_porcent');
        $Litiasis                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('litiasis_porcent');
        $CuelloCurvoSevero             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('cuello_curvo_severo_porcent');
        $DanoHeladas                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_heladas_porcent');
        $DanoGranizo                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_granizo_porcent');
        $PedunculoCortado              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pedunculo_cortado_porcent');
        $SinPedunculo                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_pedunculo_porcent');
        $PresenciaInsectos             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insecto_porcent');
        $Venturia                      = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('venturia_porcent');
        $OtrosCalidad                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
        $SumCalidad                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



        //RESULTADOS CONDICION
        $ChanchitoBlanco               = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('chanchito_blanco_porcent');
        $DanoPolillas                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_polilla_porcent');
        $DesgarroPeduncular            = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
        $Deshidratacion                = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
        $Escamas                       = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('escamas_porcent');
        $GrietaCrecimiento             = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grieta_crecimiento_porcent');
        $HeridaPeduncular              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('herida_peduncular_porcent');
        $HeridasAbiertas               = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
        $Machucones                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
        $Partiduras                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('partiduras_porcent');
        $Pudriciones                   = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudriciones_porcent');
        $QuemadoSol                    = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('quemado_sol_porcent');
        $ResiduosQuimicos              = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
        $Sobremadurez                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_porcent');
        $FrutosBlandos                 = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('frutos_blandos_porcent');
        $SobremadurezInterno           = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobremadurez_interno_porcent');
        $DanoMecanico                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_mecanico_porcent');
        $OtrosCondicion                = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
        $SumCondicion                  = PerasProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');




        $ConditionChunk = collect(
            [
                //CONDICION
                'Chanchito Blanco'         => $ChanchitoBlanco,
                'Daño por Polillas'        => $DanoPolillas,
                'Desgarro Peduncular'      => $DesgarroPeduncular,
                'Deshidratación'           => $Deshidratacion,
                'Escamas'                  => $Escamas,
                'Grieta de Crecimiento'    => $GrietaCrecimiento,
                'Herida Peduncular'        => $HeridaPeduncular,
                'Heridas Abiertas'         => $HeridasAbiertas,
                'Machucones'               => $Machucones,
                'Partiduras'               => $Partiduras,
                'Pudriciones'              => $Pudriciones,
                'Quemado de Sol'           => $QuemadoSol,
                'Residuos Químicos'        => $ResiduosQuimicos,
                'Sobremadurez'             => $Sobremadurez,
                'Frutos Blandos'           => $FrutosBlandos,
                'Sobremadurez Interno'     => $SobremadurezInterno,
                'Daño Mecánico'            => $DanoMecanico,
                'Otros Condición'          => $OtrosCondicion,

            ]
            );



            $QualityChunk = collect(
            [
                //CALIDAD
                'Sin PLU'               => $SinPLu,
                'Bajo Calibre'          => $BajoCalibre,
                'Sobre Calibre'         => $SobreCalibre,
                'Fondo Amarillo'        => $FondoAmarillo,
                'Falta Cubrimiento'     => $FaltaCubrimiento,
                'Manchas'               => $Manchas,
                'Roce'                  => $Roce,
                'Russet'                => $Russet,
                'Coloración Severa'     => $ColoracionSevera,
                'Descalibre'            => $Descalibre,
                'Golpe de Sol'          => $GolpeSol,
                'Ramaleo'               => $Ramaleo,
                'Deformes'              => $Deformes,
                'Heridas Cicatrizadas'  => $HeridaCicatrizada,
                'Litiasis'              => $Litiasis,
                'Cuello Curvo Severo'   => $CuelloCurvoSevero,
                'Daño por Heladas'      => $DanoHeladas,
                'Daño por Granizo'      => $DanoGranizo,
                'Pedúnculo Cortado'     => $PedunculoCortado,
                'Sin Pedúnculo'         => $SinPedunculo,
                'Presencia Insectos'    => $PresenciaInsectos,
                'Venturia'              => $Venturia,
                'Otros Calidad'         => $OtrosCalidad,
            ]
            );


            $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);
            $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);

            $CalidadDefectos         = $QualityChunk->sortDesc()->all();
            $CondicionDefectos       = $ConditionChunk->sortDesc()->all();







        return view('Peras.Procesos.Embalaje')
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


        $procesos      = PerasProceso::find($id);
        $embalaje      = ExportadoraEmbalaje::find($request->embalaje_id);



        $lastIdEmb          = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->latest()->first();
        $embalajeExist      = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->count();



        if($embalajeExist > 0){

            return back()
                ->with('ValidacionEmbalaje', 'ok');

        } else{

            $embalajes = new PerasProcesoEmbalaje();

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


            return redirect(url('Peras/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
                ->with('Guardar-registro', 'ok');

        }


    }











    //UPDATE EMBALAJE
    public function EmbalajeUpdate(Request $request, $id)
    {

        $embalajeUso       = PerasProcesoEmbalaje::find($id);
        $procesos          = PerasProceso::find($embalajeUso->proceso_id);

        $embalaje          = ExportadoraEmbalaje::find($request->embalaje_id);

        $embalajeExist     = PerasProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->where('id', '!=', $embalajeUso->id)->count();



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
            PerasProcesoMuestra::where('embalaje_id', $embalajeUso->id)
            ->update([
                "embalaje"                    => $embalajeUso->embalaje,
                "etiqueta"                    => $request->etiqueta,
                "categoria"                   => $request->categoria,
            ]);


            //Pesos Envases
            PerasProcesoPesosEnvases::where('embalaje_id', $embalajeUso->id)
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

        $embalaje    = PerasProcesoEmbalaje::find($id);


        if(PerasProcesoEmbalaje::find($id)){

            //Eliminar Imágenes
            $imagenes    = PerasProcesoImagen::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($imagenes as $img){
                $imagenesDelete = PerasProcesoImagen::where('id', $img->id)->first();

                if(Storage::delete($imagenesDelete->imagenes)){

                    $imagenesDelete->delete();

                }
            }


            //Eliminar Muestras
            $muestras  = PerasProcesoMuestra::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($muestras as $mues){
                $muestrasDelete = PerasProcesoMuestra::where('id', $mues->id)->first();
                $muestrasDelete->delete();

            }


             //Eliminar Muestras Pesos
             $muestrasPesos  = PerasProcesoPesosEnvases::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

             foreach($muestrasPesos as $muesPes){
                 $muestrasPesosDelete = PerasProcesoPesosEnvases::where('id', $muesPes->id)->first();
                 $muestrasPesosDelete->delete();

             }



        }


        $embalaje->delete();


        return back()
            ->with('Delete-Toast', 'ok');
    }






}
