<?php

namespace App\Http\Controllers\SecadoNueces\Control;

use App\Events\CrearRegistroEvent;
use App\Events\Secadores\CreateSampleSecadores;
use App\Http\Controllers\Controller;
use App\Models\SecadoNueces\Control\ControlHumedad;
use App\Models\SecadoNueces\Control\ControlHumedadMuestra;
use App\Models\SecadoNueces\Data\DataRango;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;






class MuestrasController extends Controller
{




    public function __construct()
    {

        $this->middleware('auth');

    }







    //INDEX
    public function Index(Request $request, $id)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;



        $controles    = ControlHumedad::find($id);
        $date         = Carbon::now();
        $hora         = now()->isoFormat('HH:mm');


        $secadoresActivos = ControlHumedad::whereBetween('fecha_inicio', [$fromDate, $toDate])->where('estado', 'Activo')->get();

        //NOTAS CASCARA + SEMILLA
        $notasDataCascaraSemillas   = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'CASCARA-SEMILLA')->get();
        $rangoMaxCascaraSemillas    = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'CASCARA-SEMILLA')->max('rango_max');
        $rangoMinCascaraSemillas    = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'CASCARA-SEMILLA')->min('rango_min');

         //NOTAS SEMILLA
         $notasDataSemillas   = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'SEMILLA')->get();
         $rangoMaxSemillas    = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'SEMILLA')->max('rango_max');
         $rangoMinSemillas    = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'SEMILLA')->min('rango_min');



        $muestras        = ControlHumedadMuestra::orderBy('id', 'Desc')->where('control_id', $controles->id)->get();
        $muestrasCount   = ControlHumedadMuestra::orderBy('id', 'Desc')->where('control_id', $controles->id)->count();





        return view('SecadoNueces.ControlHumedad.Muestra')
            ->with('controles', $controles)
            ->with('muestras', $muestras)
            ->with('muestrasCount', $muestrasCount)
            ->with('date', $date)
            ->with('hora', $hora)
            ->with('secadoresActivos', $secadoresActivos)
            //DATA NOTAS
            ->with('notasDataCascaraSemillas', $notasDataCascaraSemillas)
            ->with('rangoMaxCascaraSemillas', $rangoMaxCascaraSemillas)
            ->with('rangoMinCascaraSemillas', $rangoMinCascaraSemillas)
            ->with('notasDataSemillas', $notasDataSemillas)
            ->with('rangoMaxSemillas', $rangoMaxSemillas)
            ->with('rangoMinSemillas', $rangoMinSemillas);


    }



    //DELETE
    public function Delete($id)
    {

        $muestras = ControlHumedadMuestra::find($id);
        $muestras->delete();

        return back()
            ->with('Delete-registro', 'ok');

    }







    //*******************************CASCARA + SEMILLA************************************************ */

    //GUARDAR CASCARA + SEMILLA
    public function SaveCascaraSemilla(Request $request, $id)
    {

        $controles = ControlHumedad::find($id);

        $muestraCount = ControlHumedadMuestra::where('control_id', $controles->id)
            ->where('fecha_muestra', $request->fecha_muestra)
            ->where('hora', $request->hora)
            ->where('tipo_muestra', $request->tipo_muestra)
            ->where('humedad_arriba_cs', $request->humedad_arriba_cs)
            ->where('humedad_abajo_cs', $request->humedad_abajo_cs)
            ->where('humedad_promedio_cs', $request->humedad_promedio_cs)
            ->where('calificacion', $request->calificacion)
            ->where('observaciones', $request->observaciones)
            ->count();

        if($muestraCount > 0){

            return back()
                ->with('Guardar-registro', 'ok');

        } else {

            $muestras = new ControlHumedadMuestra();
            $muestras->codigo                 = $controles->codigo;
            $muestras->exportadora            = $controles->exportadora;
            $muestras->exportadora_id         = $controles->exportadora_id;
            $muestras->productor              = $controles->productor;
            $muestras->productor_id           = $controles->productor_id;
            $muestras->campo_id               = $controles->campo_id;
            $muestras->campo                  = $controles->campo;
            $muestras->csg                    = $controles->csg;
            $muestras->especie                = $controles->especie;
            $muestras->especie_id             = $controles->especie_id;
            $muestras->variedad               = $controles->variedad;
            $muestras->variedad_id            = $controles->variedad_id;
            $muestras->fecha_inicio           = $controles->fecha_inicio;
            $muestras->hora_inicio            = $controles->hora_inicio;
            $muestras->fecha_termino          = $controles->fecha_termino;
            $muestras->hora_termino           = $controles->hora_termino;
            $muestras->tipo_secador           = $controles->tipo_secador;
            $muestras->secador                = $controles->secador;
            $muestras->secador_id             = $controles->secador_id;
            $muestras->cuartel                = $controles->cuartel;
            $muestras->lote_verde             = $controles->lote_verde;
            $muestras->lote_seco              = $controles->lote_seco;
            $muestras->planta                 = $controles->planta;
            $muestras->estado                 = $controles->estado;

            $muestras->fecha_muestra          = $request->fecha_muestra.$request->hora;
            $muestras->hora                   = $request->hora;
            $muestras->tipo_muestra           = $request->tipo_muestra;
            $muestras->humedad_arriba_cs      = $request->humedad_arriba_cs;
            $muestras->humedad_abajo_cs       = $request->humedad_abajo_cs;
            $muestras->humedad_promedio_cs    = $request->humedad_promedio_cs;
            $muestras->calificacion           = $request->calificacion;
            $muestras->color_calificacion     = $request->color_calificacion;
            $muestras->observaciones          = Str::upper($request->observaciones);
            $muestras->control_id             = $controles->id;
            $muestras->save();



            return back()
                ->with('Guardar-registro', 'ok');

        }



    }





    //EDIT
    public function EditCascaraSemilla($id)
    {

        $muestras    = ControlHumedadMuestra::find($id);
        $controles   = ControlHumedad::find($muestras->control_id);

          //NOTAS CASCARA + SEMILLA
          $notasDataCascaraSemillas   = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'CASCARA-SEMILLA')->get();
          $rangoMaxCascaraSemillas    = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'CASCARA-SEMILLA')->max('rango_max');
          $rangoMinCascaraSemillas    = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'CASCARA-SEMILLA')->min('rango_min');


        return view('SecadoNueces.ControlHumedad.EditarCascaraSemilla')
            ->with('muestras', $muestras)
            ->with('controles', $controles)
             //DATA NOTAS
             ->with('notasDataCascaraSemillas', $notasDataCascaraSemillas)
             ->with('rangoMaxCascaraSemillas', $rangoMaxCascaraSemillas)
             ->with('rangoMinCascaraSemillas', $rangoMinCascaraSemillas);

    }





    //UPDATE
    public function UpdateCascaraSemilla(Request $request, $id)
    {

        $muestras     = ControlHumedadMuestra::find($id);
        $controles    = ControlHumedad::find($muestras->control_id);



        $muestras->fecha_muestra          = $request->fecha_muestra.$request->hora;
        $muestras->hora                   = $request->hora;
        $muestras->tipo_muestra           = $request->tipo_muestra;
        $muestras->humedad_arriba_cs      = $request->humedad_arriba_cs;
        $muestras->humedad_abajo_cs       = $request->humedad_abajo_cs;
        $muestras->humedad_promedio_cs    = $request->humedad_promedio_cs;
        $muestras->calificacion           = $request->calificacion;
        $muestras->color_calificacion     = $request->color_calificacion;
        $muestras->observaciones          = Str::upper($request->observaciones);
        $muestras->save();


        return redirect()->route('secadoNueces.controlHumedad.muestras.index', $controles->id)
            ->with('Update-registro', 'ok');


    }







    //**********************************SEMILLA************************************************** */
    //GUARDAR SEMILLA
    public function SaveSemilla(Request $request, $id)
    {

        $controles = ControlHumedad::find($id);

        $muestraCount = ControlHumedadMuestra::where('control_id', $controles->id)
            ->where('fecha_muestra', $request->fecha_muestra)
            ->where('hora', $request->hora)
            ->where('tipo_muestra', $request->tipo_muestra)
            ->where('humedad_arriba_cs', $request->humedad_arriba_cs)
            ->where('humedad_abajo_cs', $request->humedad_abajo_cs)
            ->where('humedad_promedio_cs', $request->humedad_promedio_cs)
            ->where('calificacion', $request->calificacion)
            ->where('observaciones', $request->observaciones)
            ->count();

        if($muestraCount > 0){

            return back()
                ->with('Guardar-registro', 'ok');

        } else {

            $muestras = new ControlHumedadMuestra();
            $muestras->codigo                 = $controles->codigo;
            $muestras->exportadora            = $controles->exportadora;
            $muestras->exportadora_id         = $controles->exportadora_id;
            $muestras->productor              = $controles->productor;
            $muestras->productor_id           = $controles->productor_id;
            $muestras->campo_id               = $controles->campo_id;
            $muestras->campo                  = $controles->campo;
            $muestras->csg                    = $controles->csg;
            $muestras->especie                = $controles->especie;
            $muestras->especie_id             = $controles->especie_id;
            $muestras->variedad               = $controles->variedad;
            $muestras->variedad_id            = $controles->variedad_id;
            $muestras->fecha_inicio           = $controles->fecha_inicio;
            $muestras->hora_inicio            = $controles->hora_inicio;
            $muestras->fecha_termino          = $controles->fecha_termino;
            $muestras->hora_termino           = $controles->hora_termino;
            $muestras->tipo_secador           = $controles->tipo_secador;
            $muestras->secador                = $controles->secador;
            $muestras->secador_id             = $controles->secador_id;
            $muestras->cuartel                = $controles->cuartel;
            $muestras->lote_verde             = $controles->lote_verde;
            $muestras->lote_seco              = $controles->lote_seco;
            $muestras->planta                 = $controles->planta;
            $muestras->estado                 = $controles->estado;

            $muestras->fecha_muestra          = $request->fecha_muestra.$request->hora;
            $muestras->hora                   = $request->hora;
            $muestras->tipo_muestra           = $request->tipo_muestra;
            $muestras->humedad_semilla        = $request->humedad_semilla;
            $muestras->calificacion           = $request->calificacion;
            $muestras->color_calificacion     = $request->color_calificacion;
            $muestras->observaciones          = Str::upper($request->observaciones);
            $muestras->control_id             = $controles->id;
            $muestras->save();

            return back()
                ->with('Guardar-registro', 'ok');

        }



    }






    //EDIT
    public function EditSemilla($id)
    {

        $muestras    = ControlHumedadMuestra::find($id);
        $controles   = ControlHumedad::find($muestras->control_id);



           //NOTAS SEMILLA
         $notasDataSemillas   = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'SEMILLA')->get();
         $rangoMaxSemillas    = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'SEMILLA')->max('rango_max');
         $rangoMinSemillas    = DataRango::where('tipo_secador', $controles->tipo_secador)->where('tipo_medicion', 'SEMILLA')->min('rango_min');




        return view('SecadoNueces.ControlHumedad.EditarSemilla')
            ->with('muestras', $muestras)
            ->with('controles', $controles)
             //DATA NOTAS
             ->with('notasDataSemillas', $notasDataSemillas)
             ->with('rangoMaxSemillas', $rangoMaxSemillas)
             ->with('rangoMinSemillas', $rangoMinSemillas);

    }





    //UPDATE
    public function UpdateSemilla(Request $request, $id)
    {

        $muestras     = ControlHumedadMuestra::find($id);
        $controles    = ControlHumedad::find($muestras->control_id);



        $muestras->fecha_muestra          = $request->fecha_muestra.$request->hora;
        $muestras->hora                   = $request->hora;
        $muestras->tipo_muestra           = $request->tipo_muestra;
        $muestras->humedad_semilla        = $request->humedad_semilla;
        $muestras->calificacion           = $request->calificacion;
        $muestras->color_calificacion     = $request->color_calificacion;
        $muestras->observaciones          = Str::upper($request->observaciones);
        $muestras->save();


        return redirect()->route('secadoNueces.controlHumedad.muestras.index', $controles->id)
            ->with('Update-registro', 'ok');


    }
















}
