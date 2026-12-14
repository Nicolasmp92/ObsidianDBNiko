<?php

namespace App\Http\Controllers\Manzana\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Exportadoras\ExportadoraCalibre;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Manzana\Recepciones\ManzanaRecepcion;
use App\Models\Manzana\Recepciones\ManzanaRecepcionCalibre;
use App\Models\Manzana\Recepciones\ManzanaRecepcionMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManzanaCalibreController extends Controller
{





    public function __construct()
    {

        $this->middleware('auth');

    }






    //GUARDAR
    public function Save(Request $request, $id)
    {


        $recepciones            = ManzanaRecepcion::find($id);
        $muestraFisrt           = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();
        $muestra                = $muestraFisrt->numero;
        $muestrasCalibres       = $request->muestras_calibres;



        //Guardar Muestras
        $contador   = 1;
        $limite     = $muestrasCalibres;

        $array_int = [];

        while ($contador < $limite+1) {

            $array_int[] = $contador++;

        }


        foreach($array_int as $key){

            $muestras = new ManzanaRecepcionCalibre();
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
            $muestras->peso_fruto                = null;
            $muestras->recepcion_id              = $recepciones->id;
            $muestras->save();

       }





        return redirect(url('Manzana/Recepciones/Calibres/Muestras', ['id' => $recepciones->id, 'muestra' => $muestras->numero ]))
            ->with('Guardar-registro', 'ok');



    }







     //MUESTRAS
     public function Samples(Request $request, $id, $muestra)
     {

        $recepciones       = ManzanaRecepcion::find($id);
        $muestraFisrt      = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $calibres          = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();
        $calibresCount     = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '>', 0)->count();

        $calibresCountMuestra     = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('peso_fruto', '!=', NULL)->count();
        $precalibreCountFind      = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('precalibre_check', 1)->count();
        $precalibreSum            = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('precalibre_check', 1)->sum('peso_fruto');


      //DESCUENTO PARA PRE CALIBRE
      if($calibresCountMuestra == $muestraFisrt->frutos_muestra){

        if($calibresCountMuestra > 0){

            $porcentPrecalibreCheck              = $precalibreCountFind*100/$calibresCountMuestra;

            $muestraFisrt->precalibre            = $precalibreCountFind;
            $muestraFisrt->precalibre_porcent    = $porcentPrecalibreCheck;
            $muestraFisrt->save();


             //Suma Defectos Calidad
             $sumaCalidadFrutos = $muestraFisrt->coloracion_blanca+$muestraFisrt->coloracion_rojiza+$muestraFisrt->corcho+$muestraFisrt->dano_granizo+$muestraFisrt->dano_helada+
             $muestraFisrt->falta_color+$muestraFisrt->deformes+$muestraFisrt->golpe_sol+$muestraFisrt->golpe_sol_severo+$muestraFisrt->infiltracion+$muestraFisrt->manchas+
             $muestraFisrt->precalibre+$muestraFisrt->ramaleo+$muestraFisrt->roce+$muestraFisrt->russet_peduncular+$muestraFisrt->russet_superficial+$muestraFisrt->venturia+
             $muestraFisrt->otros_calidad;

             $sumaCalidadPorcent = $muestraFisrt->coloracion_blanca_porcent+$muestraFisrt->coloracion_rojiza_porcent+$muestraFisrt->corcho_porcent+$muestraFisrt->dano_granizo_porcent+
             $muestraFisrt->dano_helada_porcent+$muestraFisrt->falta_color_porcent+$muestraFisrt->deformes_porcent+$muestraFisrt->golpe_sol_porcent+$muestraFisrt->golpe_sol_severo_porcent+
             $muestraFisrt->infiltracion_porcent+$muestraFisrt->manchas_porcent+$muestraFisrt->precalibre_porcent+$muestraFisrt->ramaleo_porcent+$muestraFisrt->roce_porcent+
             $muestraFisrt->russet_peduncular_porcent+$muestraFisrt->russet_superficial_porcent+$muestraFisrt->venturia_porcent+$muestraFisrt->otros_calidad_porcent;

             $exportablePorcent      = 100-$muestraFisrt->sum_condicion-$sumaCalidadPorcent;

             $sumCalidadPorcent      = $sumaCalidadPorcent;

             $comercialPorcent       = $sumCalidadPorcent+$muestraFisrt->sum_condicion_porcent;



            $muestraFisrt->exportable               = $exportablePorcent;
            $muestraFisrt->comercial                = $comercialPorcent;
            $muestraFisrt->sum_calidad              = $sumCalidadPorcent;
            $muestraFisrt->save();




        } else {
            $porcentPrecalibreCheck   = 0;

            $muestraFisrt->precalibre            = NULL;
            $muestraFisrt->precalibre_porcent    = 0.00;
            $muestraFisrt->save();
        }


    }



        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = ManzanaRecepcionCalibre::groupBy('calibre', 'numero_orden')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('calibre', '!=', NULL)
            ->select([
                DB::raw("COUNT(`calibre`) AS `numero_calibres`"),
                'calibre', 'numero_orden'
            ])
            ->orderBy('numero_orden')
            ->get();



        foreach($calibresResult as $calRes){


            $calibresCountFind       = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $calRes->calibre)->count();

            if($calibresCount > 0){
                $porcentCalibre   = $calibresCountFind*100/$calibresCount;
            } else {
                $porcentCalibre   = 0;
            }

            $dataCalibres['labelCal'][]     = $calRes->calibre;
            $dataCalibres['dataCal'][]      = $porcentCalibre;

        }

        $dataCalibres['dataCalibres'] = json_encode($dataCalibres);



         return view('Manzana.Recepciones.CalibreMuestras', $dataCalibres)
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('calibres', $calibres)
            ->with('calibresCount', $calibresCount)
            ->with('calibresResult', $calibresResult);

     }











     //UPDATE
     public function Update(Request $request)
     {


        $recepciones     = ManzanaRecepcion::find($request->recepcion_id);
        $muestraFisrt    = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero)->first();
        $muestra         = $muestraFisrt->numero;



        foreach($request->muestra as $key => $items){


            if($request->peso_fruto[$key] != null){

                 //Calibres
                $CalibresVariedad       = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->count();
                if($CalibresVariedad > 0){
                    $calibresCount      = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->where('rango_min', '<=', $request->peso_fruto[$key])->where('rango_max', '>=', $request->peso_fruto[$key])->count();
                    $calibreFind        = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->where('rango_min', '<=', $request->peso_fruto[$key])->where('rango_max', '>=', $request->peso_fruto[$key])->first();
                    $variedadIdCheck    = $muestraFisrt->variedad_id;
                } else {
                    $calibresCount      = ExportadoraCalibreEspecie::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('estado', 'Activo')->where('rango_min', '<=', $request->peso_fruto[$key])->where('rango_max', '>=', $request->peso_fruto[$key])->count();
                    $calibreFind        = ExportadoraCalibreEspecie::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('estado', 'Activo')->where('rango_min', '<=', $request->peso_fruto[$key])->where('rango_max', '>=', $request->peso_fruto[$key])->first();
                    $variedadIdCheck    = 0;
                }


                if($calibresCount > 0){

                    $calibreName       = $calibreFind->nombre;
                    $numeroOrden       = $calibreFind->numero_orden;

                    if($calibreFind->precalibre == 1){
                        $precalibreCheck = 1;
                    } else {
                        $precalibreCheck = 0;
                    }


                } else {
                    $calibreName = null;
                    $numeroOrden = null;
                }

        } else {

            $calibreName       = null;
            $numeroOrden       = null;
            $variedadIdCheck   = 0;
            $precalibreCheck   = 0;

        }



            $update['id']                              = $request->muestra[$key];
            $update['peso_fruto']                      = $request->peso_fruto[$key];
            $update['calibre']                         = $calibreName;
            $update['numero_orden']                    = $numeroOrden;
            $update['variedad_id_check']               = $variedadIdCheck;
            $update['precalibre_check']                = $precalibreCheck;



            DB::table('manzana_recepciones_calibres')->where('id', $request->muestra[$key])->update($update);

        }



        return back()
            ->with('Update-registro', 'ok');

    }











     //DELETE
     public function Delete($id)
     {


         $muestras = DB::table('manzana_recepciones_calibres')->whereId($id)->delete();
        //  $muestras->delete();


         return back()
             ->with('Delete-toats', 'ok');

     }




      //ELIMINAR TODO
     public function AllDelete(Request $request)
     {

        $recepciones     = ManzanaRecepcion::find($request->recepcion_id);
        $muestras        = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->get();

        foreach($muestras as $item){

            $muestraFind = ManzanaRecepcionCalibre::find($item->id);
            $muestraFind->delete();

        }


        return back()
            ->with('Delete-registro', 'ok');
     }





}
