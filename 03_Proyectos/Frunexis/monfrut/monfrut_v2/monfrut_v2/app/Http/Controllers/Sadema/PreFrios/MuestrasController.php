<?php

namespace App\Http\Controllers\Sadema\PreFrios;

use App\Http\Controllers\Controller;
use App\Models\Sadema\ControlPreFrio\PreFrio;
use App\Models\Sadema\ControlPreFrio\PreFrioMuestras;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Str;



class MuestrasController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }






    //GUARDAR MUESTRAS
    public function Save(Request $request, $id)
    {

        $preFrios = PreFrio::find($id);

        $muestraExist = PreFrioMuestras::where('registro_id', $id)->where('folio', $request->folio)->count();


        // if($muestraExist > 0){

        //     return back()
        //         ->with('ValidacionMuestra', 'ok');

        // } else {

        // }



            $muestras = new PreFrioMuestras();
            $muestras->codigo                = $preFrios->codigo;
            $muestras->temporada             = $preFrios->temporada;
            $muestras->fecha                 = $preFrios->fecha;
            $muestras->especie               = $preFrios->especie;
            $muestras->especie_id            = $preFrios->especie_id;
            $muestras->tipo_embalaje         = $preFrios->tipo_embalaje;
            $muestras->tipo_ingreso          = $preFrios->tipo_ingreso;
            $muestras->cant_pallets          = $preFrios->cant_pallets;
            $muestras->cant_bins             = $preFrios->cant_bins;
            $muestras->hora_inicio           = $preFrios->hora_inicio;
            $muestras->hora_inversion_1      = $preFrios->hora_inversion_1;
            $muestras->hora_reanudacion_1    = $preFrios->hora_reanudacion_1;
            $muestras->hora_termino          = $preFrios->hora_termino;
            $muestras->numero_prefrio        = $preFrios->numero_prefrio;
            $muestras->hora_inversion_2      = $preFrios->hora_inversion_2;
            $muestras->hora_reanudacion_2    = $preFrios->hora_reanudacion_2;
            $muestras->operador_inicio       = $preFrios->operador_inicio;
            $muestras->operador_termino      = $preFrios->operador_termino;
            $muestras->fecha_termino         = $preFrios->fecha_termino;
            $muestras->horas_activo          = $preFrios->horas_activo;

            //MUESTRAS
            $muestras->tipo_transito              = $request->tipo_transito;
            $muestras->orientacion                = $request->orientacion;
            $muestras->posicion                   = $request->posicion;
            $muestras->hora_muestra               = $request->hora_muestra;
            $muestras->folio                      = Str::upper($request->folio);
            $muestras->temp_exterior_tunel        = $request->temp_exterior_tunel;
            $muestras->temp_interior_tunel        = $request->temp_interior_tunel;
            $muestras->observaciones_muestra      = Str::upper($request->observaciones_muestra);
            $muestras->registro_id                = $preFrios->id;
            $muestras->save();


            return back()
                ->with('Guardar-registro', 'ok');





    }







    //EDITAR
    public function Edit($id)
    {

        $muestras       = PreFrioMuestras::find($id);
        $preFrios       = PreFrio::find($muestras->registro_id);



        return view('Sadema.PreFrios.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('preFrios', $preFrios);

    }






    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras       = PreFrioMuestras::find($id);
        $preFrios       = PreFrio::find($muestras->registro_id);
        $muestraExist   = PreFrioMuestras::where('registro_id', $preFrios->id)->where('folio', $request->folio)->where('id', '!=', $muestras->id)->count();



        // if($muestraExist > 0){

        //     return back()
        //         ->with('ValidacionMuestra', 'ok');

        // } else {

        // }



         //MUESTRAS
         $muestras->orientacion                = $request->orientacion;
         $muestras->posicion                   = $request->posicion;
         $muestras->hora_muestra               = $request->hora_muestra;
         $muestras->folio                      = Str::upper($request->folio);
         $muestras->temp_exterior_tunel        = $request->temp_exterior_tunel;
         $muestras->temp_interior_tunel        = $request->temp_interior_tunel;
         $muestras->observaciones_muestra      = Str::upper($request->observaciones_muestra);
         $muestras->save();

         if($request->tipo_transito == 1){

             return redirect()->route('sadema.preFrios.edit', $preFrios->id)
                 ->with('Update-registro', 'ok');

         } else {

             return redirect()->route('sadema.preFrios.muestras.transitorios', $preFrios->id)
                 ->with('Update-registro', 'ok');

         }




    }






    //DELETE
    public function Delete($id)
    {

        $muestras = PreFrioMuestras::find($id);
        $muestras->delete();


        return back()
            ->with('Delete-Toast', 'ok');

    }











    //TRANSITORIOS
    public function Transitorios($id)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $preFrios       = PreFrio::find($id);
        $muestras       = PreFrioMuestras::where('registro_id', $preFrios->id)->where('tipo_transito', 2)->get();

        $hora                 = now()->isoFormat('HH:mm');
        $preFriosActivos      = PreFrio::whereBetween('fecha', [$fromDate, $toDate])->where('estado', 'Activo')->get();

         //MUESTRAS
         $muestrasIzquierda         = PreFrioMuestras::orderBy('posicion', 'asc')->orderBy('id', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 2)->where('orientacion', 'IZQUIERDA')->get();
         $muestrasIzquierdaCount    = PreFrioMuestras::orderBy('posicion', 'asc')->orderBy('id', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 2)->where('orientacion', 'IZQUIERDA')->count();
         $muestrasDerecha           = PreFrioMuestras::orderBy('posicion', 'asc')->orderBy('id', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 2)->where('orientacion', 'DERECHA')->get();
         $muestrasDerechaCount      = PreFrioMuestras::orderBy('posicion', 'asc')->orderBy('id', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 2)->where('orientacion', 'DERECHA')->count();

         $muestrasSinOrientacion           = PreFrioMuestras::orderBy('posicion', 'asc')->orderBy('id', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 2)->where('orientacion', 'NO APLICA')->get();
         $muestrasSinOrientacionCount      = PreFrioMuestras::orderBy('posicion', 'asc')->orderBy('id', 'asc')->where('registro_id', $preFrios->id)->where('tipo_transito', 2)->where('orientacion', 'NO APLICA')->count();





        return view('Sadema.PreFrios.Transitorios')
            ->with('preFrios', $preFrios)
            ->with('muestras', $muestras)
            ->with('hora', $hora)
            ->with('preFriosActivos', $preFriosActivos)
            ->with('muestrasIzquierda', $muestrasIzquierda)
            ->with('muestrasIzquierdaCount', $muestrasIzquierdaCount)
            ->with('muestrasDerecha', $muestrasDerecha)
            ->with('muestrasDerechaCount', $muestrasDerechaCount)
            ->with('muestrasSinOrientacion', $muestrasSinOrientacion)
            ->with('muestrasSinOrientacionCount', $muestrasSinOrientacionCount);

    }





}
