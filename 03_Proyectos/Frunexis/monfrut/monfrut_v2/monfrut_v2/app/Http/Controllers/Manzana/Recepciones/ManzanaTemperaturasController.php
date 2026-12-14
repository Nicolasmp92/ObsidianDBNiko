<?php

namespace App\Http\Controllers\Manzana\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Manzana\Recepciones\ManzanaRecepcion;
use App\Models\Manzana\Recepciones\ManzanaRecepcionMuestra;
use App\Models\Manzana\Recepciones\ManzanaRecepcionTemperatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManzanaTemperaturasController extends Controller
{

    public function __construct()
    {

        $this->middleware('auth');

    }






    //GUARDAR TEMPERATURAS
    public function TemperaturaSave(Request $request, $id)
    {


        $recepciones            = ManzanaRecepcion::find($id);
        $muestraFisrt           = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();
        $muestra                = $muestraFisrt->numero;
        $muestrasTemperaturas   = $request->muestras_temperaturas;



         //Guardar Muestras
         $contador   = 1;
         $limite     = $muestrasTemperaturas;

         $array_int = [];

         while ($contador < $limite+1) {

             $array_int[] = $contador++;

         }




         foreach($array_int as $key){

            $muestras = new ManzanaRecepcionTemperatura();
            $muestras->temporada                 = $recepciones->temporada;
            $muestras->codigo                    = $recepciones->codigo;
            $muestras->exportadora_id            = $recepciones->exportadora_id;
            $muestras->exportadora               = $recepciones->exportadora;
            $muestras->productor_id              = $recepciones->productor_id;
            $muestras->productor                 = $recepciones->productor;
            $muestras->campo_id                  = $recepciones->campo_id;
            $muestras->campo                     = $recepciones->campo;
            $muestras->csg                       = $recepciones->csg;
            $muestras->especie_id                = $recepciones->especie_id;
            $muestras->especie                   = $recepciones->especie;
            $muestras->variedad_id               = $recepciones->variedad_id;
            $muestras->variedad                  = $recepciones->variedad;
            $muestras->fecha_recepcion           = $recepciones->fecha_recepcion;
            $muestras->planta                    = $recepciones->planta;
            $muestras->lote                      = $recepciones->lote;
            $muestras->guia                      = $recepciones->guia;
            $muestras->numero                    = $request->numero_muestra;


            //Datos Muestras
            $muestras->temperatura               = null;
            $muestras->recepcion_id              = $recepciones->id;
            $muestras->save();

       }






        return redirect(url('Manzana/Recepciones/Temperaturas/Muestras', ['id' => $recepciones->id, 'muestra' => $muestras->numero ]))
            ->with('Guardar-registro', 'ok');



    }







     //MUESTRAS
     public function TemperaturaSamples(Request $request, $id, $muestra)
     {

         $recepciones     = ManzanaRecepcion::find($id);
         $muestraFisrt    = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
         $temperaturas    = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();



         //Temperaturas
        $avgTemperaturas            = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('temperatura');
        $TemperaturaList            = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->select('temperatura')->get();
        $countTemperaturas          = collect($TemperaturaList)->count();

        if($countTemperaturas > 0){

            $maxTempCollect         = collect($TemperaturaList)->max();
            $minTempCollect         = collect($TemperaturaList)->min();
            $maxTemperatura                   = $maxTempCollect->temperatura;
            $minTemperatura                   = $minTempCollect->temperatura;

        } else{

            $maxTemperatura                   = null;
            $minTemperatura                   = null;

        }






         return view('Manzana.Recepciones.TempMuestras')
             ->with('recepciones', $recepciones)
             ->with('muestraFisrt', $muestraFisrt)
             ->with('avgTemperaturas', $avgTemperaturas)
             ->with('temperaturas', $temperaturas)
             ->with('maxTemperatura', $maxTemperatura)
             ->with('minTemperatura', $minTemperatura)
             ->with('countTemperaturas', $countTemperaturas);

     }











     //UPDATE
     public function TemperaturaUpdate(Request $request)
     {


         $recepciones     = ManzanaRecepcion::find($request->recepcion_id);
         $muestraFisrt    = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero)->first();
         $muestra         = $muestraFisrt->numero;



         foreach($request->muestra as $key => $items){

             $update['id']                              = $request->muestra[$key];
             $update['temperatura']                     = $request->temperatura[$key];

             DB::table('manzana_recepciones_temperaturas')->where('id', $request->muestra[$key])->update($update);

         }



         return back()
             ->with('Update-registro', 'ok');

     }











     //DELETE
     public function TemperaturaDelete($id)
     {

         $muestras = ManzanaRecepcionTemperatura::find($id);
         $muestras->delete();


         return back()
             ->with('Delete-toats', 'ok');

     }


}
