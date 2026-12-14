<?php

namespace App\Http\Controllers\Peras\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Peras\Recepciones\PerasRecepcion;
use App\Models\Peras\Recepciones\PerasRecepcionCalibre;
use App\Models\Peras\Recepciones\PerasRecepcionMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;




class PerasCalibreController extends Controller
{



    public function __construct()
    {

        $this->middleware('auth');

    }






    //GUARDAR
    public function Save(Request $request, $id)
    {


        $recepciones            = PerasRecepcion::find($id);
        $muestraFisrt           = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();
        $muestra                = $muestraFisrt->numero;
        $Numero                 = $request->numero_muestra;
        $muestrasCalibres       = $request->muestras_calibres;




        //Guardar Muestras
        $contador   = 1;
        $limite     = $muestrasCalibres;

        $array_int = [];

        while ($contador < $limite+1) {

            $array_int[] = $contador++;

        }


            foreach($array_int as $key){

                $muestras = new PerasRecepcionCalibre();
                $muestras->temporada                  = $recepciones->temporada;
                $muestras->codigo                     = $recepciones->codigo;
                $muestras->exportadora_id             = $recepciones->exportadora_id;
                $muestras->exportadora                = $recepciones->exportadora;
                $muestras->productor_id               = $recepciones->productor_id;
                $muestras->productor                  = $recepciones->productor;
                $muestras->campo_id                   = $recepciones->campo_id;
                $muestras->campo                      = $recepciones->campo;
                $muestras->csg                        = $recepciones->csg;
                $muestras->especie_id                 = $recepciones->especie_id;
                $muestras->especie                    = $recepciones->especie;
                $muestras->variedad_id                = $recepciones->variedad_id;
                $muestras->variedad                   = $recepciones->variedad;
                $muestras->fecha_cosecha              = $recepciones->fecha_cosecha;
                $muestras->fecha_recepcion            = $recepciones->fecha_recepcion;
                $muestras->fecha_inspeccion           = $recepciones->fecha_inspeccion;
                $muestras->lote                       = $recepciones->lote;
                $muestras->guia                       = $recepciones->guia;
                $muestras->bins                       = $recepciones->bins;
                $muestras->hora                       = $recepciones->hora;
                $muestras->sdp                        = $recepciones->sdp;
                $muestras->planta                     = $recepciones->planta;

                $muestras->numero                     = $Numero;

                //Datos Muestras
                $muestras->peso_fruto                = null;
                $muestras->recepcion_id              = $recepciones->id;
                $muestras->save();

           }




        return redirect(url('Peras/Recepciones/Calibres/Muestras', ['id' => $recepciones->id, 'muestra' => $muestras->numero ]))
            ->with('Guardar-registro', 'ok');



    }







     //MUESTRAS
     public function Samples(Request $request, $id, $muestra)
     {

        $recepciones     = PerasRecepcion::find($id);
        $muestraFisrt    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $calibres        = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();
        $calibresCount   = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '>', 0)->count();


        // $calibresCountTotal       = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $calibresCountMuestra     = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('peso_fruto', '!=', NULL)->count();
        $precalibreCountFind      = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('precalibre_check', 1)->count();
        $precalibreSum            = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('precalibre_check', 1)->sum('peso_fruto');


        //DESCUENTO PARA PRE CALIBRE
        if($calibresCountMuestra == $muestraFisrt->frutos_muestra){

            if($calibresCountMuestra > 0){

                $porcentPrecalibreCheck              = $precalibreCountFind*100/$calibresCountMuestra;

                $muestraFisrt->precalibre            = $precalibreCountFind;
                $muestraFisrt->precalibre_porcent    = $porcentPrecalibreCheck;
                $muestraFisrt->save();


                 //Suma Defectos Calidad
                 $sumaCalidadFrutos = $muestraFisrt->sobre_calibre+$muestraFisrt->precalibre+$muestraFisrt->color_fondo_amarillo+$muestraFisrt->dano_granizo+$muestraFisrt->dano_helada+
                 $muestraFisrt->falta_color_cubrimiento+$muestraFisrt->deformes+$muestraFisrt->golpe_sol+$muestraFisrt->litiasis+$muestraFisrt->manchas+$muestraFisrt->ramaleo+
                 $muestraFisrt->roce+$muestraFisrt->russet+$muestraFisrt->extra_calidad+$muestraFisrt->otros_calidad;

                 $sumaCalidadPorcent = $muestraFisrt->sobre_calibre_porcent+$muestraFisrt->precalibre_porcent+$muestraFisrt->color_fondo_amarillo_porcent+
                 $muestraFisrt->dano_granizo_porcent+$muestraFisrt->dano_helada_porcent+$muestraFisrt->falta_color_cubrimiento_porcent+$muestraFisrt->deformes_porcent+
                 $muestraFisrt->golpe_sol_porcent+$muestraFisrt->litiasis_porcent+$muestraFisrt->manchas_porcent+$muestraFisrt->ramaleo_porcent+
                 $muestraFisrt->roce_porcent+$muestraFisrt->russet_porcent+$muestraFisrt->extra_calidad_porcent+$muestraFisrt->otros_calidad_porcent;


                 $exportable             = $muestraFisrt->frutos_muestra-$muestraFisrt->sum_condicion-$sumaCalidadFrutos;
                 $exportablePorcent      = 100-$muestraFisrt->sum_condicion_porcent-$sumaCalidadPorcent;

                 $sumCalidad             = $sumaCalidadFrutos;
                 $sumCalidadPorcent      = $sumaCalidadPorcent;


                 $comercial              = $sumaCalidadFrutos+$muestraFisrt->sum_condicion;
                 $comercialPorcent       = $sumCalidadPorcent+$muestraFisrt->sum_condicion_porcent;




                // $exportable             = $muestraFisrt->exportable-$muestraFisrt->precalibre;
                // $exportablePorcent      = $muestraFisrt->exportable_porcent-$muestraFisrt->precalibre_porcent;

                // $sumCalidad             = $muestraFisrt->sum_calidad+$muestraFisrt->precalibre;
                // $sumCalidadPorcent      = $muestraFisrt->sum_calidad_porcent+$muestraFisrt->precalibre_porcent;


                // $comercial              = $muestraFisrt->comercial+$muestraFisrt->precalibre;
                // $comercialPorcent       = $muestraFisrt->comercial_porcent+$muestraFisrt->precalibre_porcent;


                $muestraFisrt->exportable               = $exportable;
                $muestraFisrt->exportable_porcent       = $exportablePorcent;
                $muestraFisrt->comercial                = $comercial;
                $muestraFisrt->comercial_porcent        = $comercialPorcent;
                $muestraFisrt->sum_calidad              = $sumCalidad;
                $muestraFisrt->sum_calidad_porcent      = $sumCalidadPorcent;
                $muestraFisrt->save();




            } else {
                $porcentPrecalibreCheck   = 0;

                $muestraFisrt->precalibre            = NULL;
                $muestraFisrt->precalibre_porcent    = 0.00;
                $muestraFisrt->save();
            }


        }


        //Calibres
        // $CalibresVariedad       = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->count();
        // if($CalibresVariedad > 0){
        //     $calibreFind           = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->get();
        // } else {
        //     $calibreFind           = ExportadoraCalibreEspecie::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('estado', 'Activo')->get();
        // }


        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = PerasRecepcionCalibre::groupBy('calibre', 'numero_orden')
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


            $calibresCountFind       = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $calRes->calibre)->count();

            if($calibresCount > 0){
                $porcentCalibre   = $calibresCountFind*100/$calibresCount;
            } else {
                $porcentCalibre   = 0;
            }

            $dataCalibres['labelCal'][]     = $calRes->calibre;
            $dataCalibres['dataCal'][]      = $porcentCalibre;

        }

        $dataCalibres['dataCalibres'] = json_encode($dataCalibres);





         return view('Peras.Recepciones.CalibresMuestras', $dataCalibres)
             ->with('recepciones', $recepciones)
             ->with('muestraFisrt', $muestraFisrt)
             ->with('calibres', $calibres)
             ->with('calibresCount', $calibresCount)
             ->with('calibresResult', $calibresResult);



     }











     //UPDATE
     public function Update(Request $request)
     {


         $recepciones     = PerasRecepcion::find($request->recepcion_id);
         $muestraFisrt    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero)->first();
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

                    $calibreName        = $calibreFind->nombre;
                    $calibreSerie       = $calibreFind->serie;
                    $numeroOrden       = $calibreFind->numero_orden;

                    if($calibreFind->precalibre == 1){
                        $precalibreCheck = 1;
                    } else {
                        $precalibreCheck = 0;
                    }


                } else {
                    $calibreName  = null;
                    $calibreSerie = null;
                    $numeroOrden  = null;
                }

        } else {

            $calibreName       = null;
            $calibreSerie      = null;
            $numeroOrden       = null;
            $variedadIdCheck   = 0;
            $precalibreCheck   = 0;

        }


        $update['id']                              = $request->muestra[$key];
        $update['peso_fruto']                      = $request->peso_fruto[$key];
        $update['calibre']                         = $calibreName;
        $update['serie']                           = $calibreSerie;
        $update['numero_orden']                    = $numeroOrden;
        $update['variedad_id_check']               = $variedadIdCheck;
        $update['precalibre_check']                = $precalibreCheck;



         DB::table('peras_recepciones_calibres')->where('id', $request->muestra[$key])->update($update);


     }




     return back()
        ->with('Update-registro', 'ok');

    }






     //DELETE
     public function Delete($id)
     {

         $muestras = PerasRecepcionCalibre::find($id);
         $muestras->delete();


         return back()
             ->with('Delete-toats', 'ok');

     }








     //ELIMINAR TODO
     public function AllDelete(Request $request)
     {

        $recepciones     = PerasRecepcion::find($request->recepcion_id);
        $muestras        = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->get();

        foreach($muestras as $item){

            $muestraFind = PerasRecepcionCalibre::find($item->id);
            $muestraFind->delete();

        }


        return back()
            ->with('Delete-registro', 'ok');
     }





}
