<?php

namespace App\Http\Controllers\Carozos\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Procesos\CarozosProceso;
use App\Models\Carozos\Procesos\CarozosProcesoDescarte;
use App\Models\Carozos\Procesos\CarozosProcesoDescarteImagen;
use App\Models\Carozos\Procesos\CarozosProcesoEmbalaje;
use App\Models\Carozos\Procesos\CarozosProcesoImagen;
use App\Models\Carozos\Procesos\CarozosProcesoMuestra;
use App\Models\Carozos\Procesos\CarozosProcesoPesosEnvases;
use App\Models\Data\Inspector;
use App\Models\Data\NormaCalidad;
use App\Models\Data\Planta;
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




class CarozosProcesosController extends Controller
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
        $especies            = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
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




        $procesos   = CarozosProceso::whereBetween('fecha_proceso', [$fromDate, $toDate])
            ->Exportadoras($RequestExportadoras)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Proceso($RequestProcesos)
            ->Codigo($RequestCodigo)
            ->orderBy('id', 'Desc')
            ->paginate(10);





        return view('Carozos.Procesos.Index')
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



        $procesos = new CarozosProceso();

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

        $procesoFind    = CarozosProceso::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->save();




        $embalajes = new CarozosProcesoEmbalaje();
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




        return redirect(url('Carozos/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
            ->with('Guardar-registro', 'ok');

    }








    //INFO
    public function Info($id)
    {

        $procesos            = CarozosProceso::find($id);
        $embalajes           = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajesData       = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();

        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();

        $normasCalidad       = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount  = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();



        return view('Carozos.Procesos.Informacion')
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

         $procesos   = CarozosProceso::find($id);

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

        $procesoFind    = CarozosProceso::find($procesos->id);
        $procesoFind->codigo                    = Str::upper($CodEspecie.$CodVariedad.'P-'.$procesoFind->id);
        $procesoFind->save();


        //Muestra
       CarozosProcesoMuestra::where('proceso_id', $procesos->id)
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
        CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)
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
        CarozosProcesoDescarte::where('proceso_id', $procesos->id)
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
         CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)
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

        $procesos        =  CarozosProceso::find($id);
        $imagenes        =  CarozosProcesoImagen::where('proceso_id', $id)->get();
        $descarteImg     =  CarozosProcesoDescarteImagen::where('proceso_id', $id)->get();



        foreach ($imagenes as $delete) {
            $imagenesDelete = CarozosProcesoImagen::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }

         foreach ($descarteImg as $delete){
            $desImagenesDelete = CarozosProcesoDescarteImagen::where('id', $delete->id)->first();

            if(Storage::delete($desImagenesDelete->imagenes)){
                $desImagenesDelete->delete();
            }

         }


         DB::table('carozos_procesos')->where('id', $id)->Delete();
        //  $procesos->delete();



        return back()
            ->with('Delete-registro', 'ok');
    }























    //****************************************EMBALAJE************************************************** */
    public function Embalaje($id, $muestra)
    {



        $procesos           = CarozosProceso::find($id);
        $embalajes          = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajeSelect     = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->where('numero', $muestra)->first();
        $embalajesData      = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
        $hora               = now()->isoFormat('HH:mm');
        $muestras           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $normasCalidad      = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();


        $imagenes           = CarozosProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $imagenCount        = CarozosProcesoImagen::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

        $pesosEnvasesCount  = CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $pesosEnvases       = CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->get();
        $porcentPesosEnv    = CarozosProcesoPesosEnvases::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('aceptado_porcent');



          //Grafico de Notas
          $MuestrasCount      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->count();

          //Calidad
          $ACalidad           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'A')->count();
          $BCalidad           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'B')->count();
          $CCalidad           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_calidad', 'C')->count();

          //Condición
          $UnoCondicion       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '1')->count();
          $DosCondicion       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '2')->count();
          $TresCondicion      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->where('nota_condicion', '3')->count();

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
    $SinPLu                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sin_plu_porcent');
    $FondoVerde                    = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fondo_verde_porcent');
    $FaltaCubrimiento              = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('falta_cubrimiento_porcent');
    $HeridasCicatrizadas           = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_cicatrizadas_porcent');
    $Russet                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('russet_porcent');
    $Manchas                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('manchas_roce_porcent');
    $GolpeSol                      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('golpe_sol_porcent');
    $Deformes                      = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deformes_porcent');
    $Inking                        = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('inking_porcent');
    $Virosis                       = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('virosis_porcent');
    $BajoCalibre                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('bajo_calibre_porcent');
    $SobreCalibre                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sobre_calibre_porcent');
    $OtrosCalidad                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_calidad_porcent');
    $SumCalidad                    = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_calidad_porcent');



    //RESULTADOS CONDICION
    $CarozoPartido                 = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('carozo_partido_porcent');
    $Deshidratacion                = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('deshidratacion_porcent');
    $DesgarroPeduncular            = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('desgarro_peduncular_porcent');
    $FrutaElastica                 = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fruta_elastica_porcent');
    $GrietaCrecimiento             = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('grieta_crecimiento_porcent');
    $SuturaAbierta                 = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sutura_abierta_porcent');
    $FrutaBlanda                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('fruta_blanda_porcent');
    $Machucones                    = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('machucones_porcent');
    $PuntaBlanda                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('punta_blanda_porcent');
    $HeridasAbiertas               = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('heridas_porcent');
    $DanoInsectos                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_insectos_porcent');
    $Pudriciones                   = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('pudricion_porcent');
    $ResiduosQuimicos              = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('residuos_quimicos_porcent');
    $PresenciaInsectos             = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('presencia_insectos_porcent');
    $DanoMecanico                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('dano_mecanico_porcent');
    $OtrosCondicion                = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('otros_condicion_porcent');
    $SumCondicion                  = CarozosProcesoMuestra::where('proceso_id', $procesos->id)->where('embalaje_id', $embalajeSelect->id)->avg('sum_condicion_porcent');




       $ConditionChunk = collect(
        [
            //CONDICION
            'Carozo Partido'           => $CarozoPartido,
            'Deshidratación'           => $Deshidratacion,
            'Desgarro Peduncular'      => $DesgarroPeduncular,
            'Fruta Elástica'           => $FrutaElastica,
            'Grieta de Crecimiento'    => $GrietaCrecimiento,
            'Sutura Abierta'           => $SuturaAbierta,
            'Fruta Blanda'             => $FrutaBlanda,
            'Machucones'               => $Machucones,
            'Punta Blanda'             => $PuntaBlanda,
            'Heridas Abiertas'         => $HeridasAbiertas,
            'Daño por Insectos'        => $DanoInsectos,
            'Pudriciones'              => $Pudriciones,
            'Residuos Químicos'        => $ResiduosQuimicos,
            'Presencia de Insectos'    => $PresenciaInsectos,
            'Daño Mecánico'            => $DanoMecanico,
            'Otros Condicion'          => $OtrosCondicion,

        ]
        );



        $QualityChunk = collect(
        [
            //CALIDAD
            'Sin PLU'                => $SinPLu,
            'Fondo Verde'            => $FondoVerde,
            'Falta Cubrimiento'      => $FaltaCubrimiento,
            'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
            'Russet'                 => $Russet,
            'Manchas'                => $Manchas,
            'Golpe de Sol'           => $GolpeSol,
            'Deformes'               => $Deformes,
            'Inking'                 => $Inking,
            'Virosis'                => $Virosis,
            'Bajo Calibre'           => $BajoCalibre,
            'Sobre Calibre'          => $SobreCalibre,
            'Otros Calidad'          => $OtrosCalidad,
        ]
        );


        $QualityCriticalPoints = $QualityChunk->sortDesc()->take(2);
        $ConditionCriticalPoints = $ConditionChunk->sortDesc()->take(2);

        $CalidadDefectos         = $QualityChunk->sortDesc()->all();
        $CondicionDefectos       = $ConditionChunk->sortDesc()->all();







        return view('Carozos.Procesos.Embalaje')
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


        $procesos      = CarozosProceso::find($id);
        $embalaje      = ExportadoraEmbalaje::find($request->embalaje_id);



        $lastIdEmb          = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->latest()->first();
        $embalajeExist      = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->count();



        if($embalajeExist > 0){

            return back()
                ->with('ValidacionEmbalaje', 'ok');

        } else{

            $embalajes = new CarozosProcesoEmbalaje();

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


            return redirect(url('Carozos/Procesos/Embalaje', ['id' => $procesos->id, $embalajes->numero]))
                ->with('Guardar-registro', 'ok');

        }


    }











    //UPDATE EMBALAJE
    public function EmbalajeUpdate(Request $request, $id)
    {

        $embalajeUso       = CarozosProcesoEmbalaje::find($id);
        $procesos          = CarozosProceso::find($embalajeUso->proceso_id);

        $embalaje          = ExportadoraEmbalaje::find($request->embalaje_id);

        $embalajeExist     = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->where('embalaje', $embalaje->embalaje)->where('categoria', $request->categoria)->where('posee_plu', $request->posee_plu)->where('id', '!=', $embalajeUso->id)->count();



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
            CarozosProcesoMuestra::where('embalaje_id', $embalajeUso->id)
            ->update([
                "embalaje"                    => $embalajeUso->embalaje,
                "etiqueta"                    => $request->etiqueta,
                "categoria"                   => $request->categoria,
            ]);


            //Pesos Envases
            CarozosProcesoPesosEnvases::where('embalaje_id', $embalajeUso->id)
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

        $embalaje    = CarozosProcesoEmbalaje::find($id);


        if(CarozosProcesoEmbalaje::find($id)){

            //Eliminar Imágenes
            $imagenes    = CarozosProcesoImagen::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($imagenes as $img){
                $imagenesDelete = CarozosProcesoImagen::where('id', $img->id)->first();

                if(Storage::delete($imagenesDelete->imagenes)){

                    $imagenesDelete->delete();

                }
            }


            //Eliminar Muestras
            $muestras  = CarozosProcesoMuestra::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

            foreach($muestras as $mues){
                $muestrasDelete = CarozosProcesoMuestra::where('id', $mues->id)->first();
                $muestrasDelete->delete();

            }


             //Eliminar Muestras Pesos
             $muestrasPesos  = CarozosProcesoPesosEnvases::where('embalaje_id', $embalaje->id)->where('proceso_id', $embalaje->proceso_id)->get();

             foreach($muestrasPesos as $muesPes){
                 $muestrasPesosDelete = CarozosProcesoPesosEnvases::where('id', $muesPes->id)->first();
                 $muestrasPesosDelete->delete();

             }



        }


        $embalaje->delete();


        return back()
            ->with('Delete-Toast', 'ok');
    }






}
