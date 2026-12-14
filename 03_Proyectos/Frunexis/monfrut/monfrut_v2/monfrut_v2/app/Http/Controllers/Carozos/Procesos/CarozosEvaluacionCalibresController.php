<?php

namespace App\Http\Controllers\Carozos\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Procesos\CarozosProceso;
use App\Models\Carozos\Procesos\CarozosProcesoEmbalaje;
use App\Models\Carozos\Procesos\CarozosProcesoEvaluacionCalibre;
use App\Models\Data\Inspector;
use App\Models\Data\NormaCalidad;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;




class CarozosEvaluacionCalibresController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }



    //INDEX
    public function Index($id)
    {

        $procesos              = CarozosProceso::find($id);
        $muestras              = CarozosProcesoEvaluacionCalibre::orderBy('id', 'Desc')->where('proceso_id', $procesos->id)->get();
        $hora                  = now()->isoFormat('HH:mm');

        $normasCalidad         = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->get();
        $normasCalidadCount    = NormaCalidad::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->count();
        $embalajes             = CarozosProcesoEmbalaje::where('proceso_id', $procesos->id)->get();
        $embalajesList         = ExportadoraEmbalaje::where('especie_id', $procesos->especie_id)->where('exportadora_id', $procesos->exportadora_id)->where('estado', 'Activo')->get();
        $inspectores           = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

        $muestrasCount         = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->count();


         //Calibres
         $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->count();
         if($CalibresVariedad > 0){
             $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->get();
         } else {
             $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();
         }


         //PORCENTAJES
         $porcentAprobado        = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->avg('aceptado_porcent');
         $porcentBajoCalibre     = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->avg('bajo_calibre_porcent');
         $porcentSobreCalibre    = CarozosProcesoEvaluacionCalibre::where('proceso_id', $procesos->id)->avg('sobre_calibre_porcent');


         $evaluacionCalibres = CarozosProcesoEvaluacionCalibre::groupBy('calibre', 'rango_min', 'rango_max', 'tipo_medicion', 'proceso_id')
            ->where('proceso_id', $procesos->id)
            ->select([
                DB::raw("AVG(`aceptado_porcent`) AS `total_aceptado_porcent`"),
                DB::raw("AVG(`bajo_calibre_porcent`) AS `total_bajo_calibre_porcent`"),
                DB::raw("AVG(`sobre_calibre_porcent`) AS `total_sobre_calibre_porcent`"),
                'calibre', 'rango_min', 'rango_max', 'tipo_medicion', 'proceso_id'])
            ->orderBy('calibre', 'asc')
            ->get();





        return view('Carozos.Procesos.EvaluacionCalibres')
            ->with('procesos', $procesos)
            ->with('muestras', $muestras)
            ->with('hora', $hora)
            ->with('normasCalidad', $normasCalidad)
            ->with('normasCalidadCount', $normasCalidadCount)
            ->with('embalajes', $embalajes)
            ->with('embalajesList', $embalajesList)
            ->with('inspectores', $inspectores)
            ->with('muestrasCount', $muestrasCount)
            ->with('calibres', $calibres)
            ->with('evaluacionCalibres', $evaluacionCalibres)
            //PORCENTAJES
            ->with('porcentAprobado', $porcentAprobado)
            ->with('porcentBajoCalibre', $porcentBajoCalibre)
            ->with('porcentSobreCalibre', $porcentSobreCalibre);



    }







    //GUARDAR EVALUACION
    public function Save(Request $request, $id)
    {

        $procesos = CarozosProceso::find($id);


         //Calibres
         $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->count();
         if($CalibresVariedad > 0){
             $calibreFind           = ExportadoraCalibreVariedad::find($request->calibre_id);
             $calibreNombre         = $calibreFind->nombre;
             $calibreID             = $calibreFind->id;
         } else {
             $calibreFind           = ExportadoraCalibreEspecie::find($request->calibre_id);
             $calibreNombre         = $calibreFind->nombre;
             $calibreID             = $calibreFind->id;
         }



        $muestras  = new CarozosProcesoEvaluacionCalibre();

        //Info General
        $muestras->temporada                 = $procesos->temporada;
        $muestras->proceso                   = $procesos->proceso;
        $muestras->codigo                    = $procesos->codigo;
        $muestras->exportadora               = $procesos->exportadora;
        $muestras->exportadora_id            = $procesos->exportadora_id;
        $muestras->productor                 = $procesos->productor;
        $muestras->productor_id              = $procesos->productor_id;
        $muestras->campo_id                  = $procesos->campo_id;
        $muestras->campo                     = $procesos->campo;
        $muestras->csg                       = $procesos->csg;
        $muestras->especie                   = $procesos->especie;
        $muestras->especie_id                = $procesos->especie_id;
        $muestras->variedad                  = $procesos->variedad;
        $muestras->variedad_id               = $procesos->variedad_id;
        $muestras->fecha_proceso             = $procesos->fecha_proceso;
        $muestras->turno                     = $procesos->turno;
        $muestras->planta                    = $procesos->planta;

        $muestras->hora                      = $request->hora;
        $muestras->inspector                 = $request->inspector;
        $muestras->calibre                   = $calibreNombre;
        $muestras->calibre_id                = $calibreID;
        $muestras->rango_min                 = $request->rango_min;
        $muestras->rango_max                 = $request->rango_max;
        $muestras->tipo_medicion             = $request->tipo_medicion;
        $muestras->salida                    = $request->salida;

        $muestras->peso_1                 = $request->peso_1;
        $muestras->peso_2                 = $request->peso_2;
        $muestras->peso_3                 = $request->peso_3;
        $muestras->peso_4                 = $request->peso_4;
        $muestras->peso_5                 = $request->peso_5;
        $muestras->peso_6                 = $request->peso_6;
        $muestras->peso_7                 = $request->peso_7;
        $muestras->peso_8                 = $request->peso_8;
        $muestras->peso_9                 = $request->peso_9;
        $muestras->peso_10                = $request->peso_10;

        $muestras->peso_11                 = $request->peso_11;
        $muestras->peso_12                 = $request->peso_12;
        $muestras->peso_13                 = $request->peso_13;
        $muestras->peso_14                 = $request->peso_14;
        $muestras->peso_15                 = $request->peso_15;
        $muestras->peso_16                 = $request->peso_16;
        $muestras->peso_17                 = $request->peso_17;
        $muestras->peso_18                 = $request->peso_18;
        $muestras->peso_19                 = $request->peso_19;
        $muestras->peso_20                 = $request->peso_20;

        $muestras->peso_21                 = $request->peso_21;
        $muestras->peso_22                 = $request->peso_22;
        $muestras->peso_23                 = $request->peso_23;
        $muestras->peso_24                 = $request->peso_24;
        $muestras->peso_25                 = $request->peso_25;
        $muestras->peso_26                 = $request->peso_26;
        $muestras->peso_27                 = $request->peso_27;
        $muestras->peso_28                 = $request->peso_28;
        $muestras->peso_29                 = $request->peso_29;
        $muestras->peso_30                 = $request->peso_30;

        $muestras->frutos_evaluados        = $request->frutos_evaluados;
        $muestras->bajo_calibre_porcent    = $request->bajo_calibre_porcent;
        $muestras->sobre_calibre_porcent   = $request->sobre_calibre_porcent;
        $muestras->aceptado_porcent        = $request->aceptado_porcent;
        $muestras->observaciones           = Str::upper($request->observaciones);
        $muestras->proceso_id              = $procesos->id;
        $muestras->save();

        return back()
            ->with('Guardar-registro', 'ok');


    }







    //EDITAR
    public function Edit($id)
    {

        $muestras    = CarozosProcesoEvaluacionCalibre::find($id);
        $procesos    = CarozosProceso::find($muestras->proceso_id);

        $inspectores           = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();

         //Calibres
         $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->count();
         if($CalibresVariedad > 0){
             $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->where('estado', 'Activo')->get();
         } else {
             $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('estado', 'Activo')->get();
         }




         return view('Carozos.Procesos.EditEvaluacionCalibres')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos)
            ->with('inspectores', $inspectores)
            ->with('calibres', $calibres);



    }






    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras    = CarozosProcesoEvaluacionCalibre::find($id);
        $procesos    = CarozosProceso::find($muestras->proceso_id);


         //Calibres
         $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $procesos->exportadora_id)->where('especie_id', $procesos->especie_id)->where('variedad_id', $procesos->variedad_id)->count();
         if($CalibresVariedad > 0){
             $calibreFind           = ExportadoraCalibreVariedad::find($request->calibre_id);
             $calibreNombre         = $calibreFind->nombre;
             $calibreID             = $calibreFind->id;
         } else {
             $calibreFind           = ExportadoraCalibreEspecie::find($request->calibre_id);
             $calibreNombre         = $calibreFind->nombre;
             $calibreID             = $calibreFind->id;
         }




         $muestras->hora                      = $request->hora;
         $muestras->inspector                 = $request->inspector;
         $muestras->calibre                   = $calibreNombre;
         $muestras->calibre_id                = $calibreID;
         $muestras->rango_min                 = $request->rango_min;
         $muestras->rango_max                 = $request->rango_max;
         $muestras->tipo_medicion             = $request->tipo_medicion;
         $muestras->salida                    = $request->salida;

         $muestras->peso_1                 = $request->peso_1;
         $muestras->peso_2                 = $request->peso_2;
         $muestras->peso_3                 = $request->peso_3;
         $muestras->peso_4                 = $request->peso_4;
         $muestras->peso_5                 = $request->peso_5;
         $muestras->peso_6                 = $request->peso_6;
         $muestras->peso_7                 = $request->peso_7;
         $muestras->peso_8                 = $request->peso_8;
         $muestras->peso_9                 = $request->peso_9;
         $muestras->peso_10                = $request->peso_10;

         $muestras->peso_11                 = $request->peso_11;
         $muestras->peso_12                 = $request->peso_12;
         $muestras->peso_13                 = $request->peso_13;
         $muestras->peso_14                 = $request->peso_14;
         $muestras->peso_15                 = $request->peso_15;
         $muestras->peso_16                 = $request->peso_16;
         $muestras->peso_17                 = $request->peso_17;
         $muestras->peso_18                 = $request->peso_18;
         $muestras->peso_19                 = $request->peso_19;
         $muestras->peso_20                 = $request->peso_20;

         $muestras->peso_21                 = $request->peso_21;
         $muestras->peso_22                 = $request->peso_22;
         $muestras->peso_23                 = $request->peso_23;
         $muestras->peso_24                 = $request->peso_24;
         $muestras->peso_25                 = $request->peso_25;
         $muestras->peso_26                 = $request->peso_26;
         $muestras->peso_27                 = $request->peso_27;
         $muestras->peso_28                 = $request->peso_28;
         $muestras->peso_29                 = $request->peso_29;
         $muestras->peso_30                 = $request->peso_30;

         $muestras->frutos_evaluados        = $request->frutos_evaluados;
         $muestras->bajo_calibre_porcent    = $request->bajo_calibre_porcent;
         $muestras->sobre_calibre_porcent   = $request->sobre_calibre_porcent;
         $muestras->aceptado_porcent        = $request->aceptado_porcent;
         $muestras->observaciones           = Str::upper($request->observaciones);
         $muestras->proceso_id              = $procesos->id;
         $muestras->save();





        return redirect()->route('carozos.procesos.evaluacionCalibres.index', $procesos->id)
            ->with('Update-registro', 'ok');

    }






    //ELIMINAR
    public function Delete($id)
    {

        $muestras    = CarozosProcesoEvaluacionCalibre::find($id);
        $muestras->delete();


        return back()
            ->with('Delete-registro', 'ok');

    }





}
