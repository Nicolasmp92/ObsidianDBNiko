<?php

namespace App\Http\Controllers\Cerezas\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Recepciones\CerezasRecepcion;
use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
use App\Models\Cerezas\Recepciones\CerezasRecepcionTemperatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CerezasTemperaturasController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR TEMPERATURAS
    public function Save(Request $request, $id)
    {

        $recepciones            = CerezasRecepcion::find($id);
        $muestraFisrt           = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();
        $muestra                = $muestraFisrt->numero;
        $numero                 = $request->numero_muestra;
        $muestrasTemperaturas   = $request->muestras_temperaturas;



        //Guardar Muestras
        $contador   = 1;
        $limite     = $muestrasTemperaturas;

        $array_int = [];

        while ($contador < $limite+1) {
            $array_int[] = $contador++;
        }



        foreach($array_int as $key){

            $muestras = new CerezasRecepcionTemperatura();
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
            $muestras->fecha_cosecha             = $recepciones->fecha_cosecha;
            $muestras->fecha_recepcion           = $recepciones->fecha_recepcion;
            $muestras->fecha_inspeccion          = $recepciones->fecha_inspeccion;
            $muestras->lote                      = $recepciones->lote;
            $muestras->guia                      = $recepciones->guia;
            $muestras->bins                      = $recepciones->bins;
            $muestras->totes                     = $recepciones->totes;
            $muestras->sdp                       = $recepciones->sdp;
            $muestras->planta                    = $recepciones->planta;
            $muestras->segregacion               = $recepciones->segregacion;
            $muestras->numero                    = $numero;

            //Datos Muestras
            $muestras->temperatura               = null;
            $muestras->recepcion_id              = $recepciones->id;
            $muestras->save();
       }




        return redirect(url('Cerezas/Recepciones/Temperaturas/Muestras', ['id' => $recepciones->id, 'muestra' => $muestras->numero ]))
            ->with('Guardar-registro', 'ok');

    }







     //MUESTRAS
     public function Samples(Request $request, $id, $muestra)
     {

         $recepciones     = CerezasRecepcion::find($id);
         $muestraFisrt    = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();

         $temperaturas    = CerezasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();

         //Temperaturas
        $avgTemperaturas            = CerezasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', '>', 0)->avg('temperatura');
        $TemperaturaList            = CerezasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', '>', 0)->select('temperatura')->get();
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






         return view('Cerezas.Recepciones.TempMuestras')
             ->with('recepciones', $recepciones)
             ->with('muestraFisrt', $muestraFisrt)
             ->with('avgTemperaturas', $avgTemperaturas)
             ->with('temperaturas', $temperaturas)
             ->with('maxTemperatura', $maxTemperatura)
             ->with('minTemperatura', $minTemperatura)
             ->with('countTemperaturas', $countTemperaturas);


     }











     //UPDATE
     public function Update(Request $request)
     {

         $recepciones     = CerezasRecepcion::find($request->recepcion_id);
         $muestraFisrt    = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero)->first();
         $muestra         = $muestraFisrt->numero;

         foreach($request->muestra as $key => $items){

             $update['id']                              = $request->muestra[$key];
             $update['temperatura']                     = $request->temperatura[$key];

             DB::table('cerezas_recepciones_temperaturas')->where('id', $request->muestra[$key])->update($update);

         }


         return back()
             ->with('Update-registro', 'ok');
     }








     //DELETE
     public function Delete($id)
     {
         $muestras = CerezasRecepcionTemperatura::find($id);
         $muestras->delete();

         return back()
             ->with('Delete-toats', 'ok');

     }




    //ELIMINAR TODO
    public function AllDelete(Request $request)
    {

        $recepciones     = CerezasRecepcion::find($request->recepcion_id);
        $muestras        = CerezasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->get();

        foreach($muestras as $item){

            $muestraFind = CerezasRecepcionTemperatura::find($item->id);
            $muestraFind->delete();

        }


        return back()
            ->with('Delete-registro', 'ok');
    }




}
