<?php

namespace App\Http\Controllers\Carozos\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Recepciones\CarozosRecepcion;
use App\Models\Carozos\Recepciones\CarozosRecepcionCalibre;
use App\Models\Carozos\Recepciones\CarozosRecepcionMuestra;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;




class CarozosCalibreController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }






    //GUARDAR
    public function Save(Request $request, $id)
    {


        $recepciones            = CarozosRecepcion::find($id);
        $muestraFisrt           = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();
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

                $muestras = new CarozosRecepcionCalibre();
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
                $muestras->sdp                        = $recepciones->sdp;
                $muestras->planta                     = $recepciones->planta;

                $muestras->numero                     = $Numero;

                //Datos Muestras
                $muestras->peso_fruto                = null;
                $muestras->recepcion_id              = $recepciones->id;
                $muestras->save();

           }




        return redirect(url('Carozos/Recepciones/Calibres/Muestras', ['id' => $recepciones->id, 'muestra' => $muestras->numero ]))
            ->with('Guardar-registro', 'ok');



    }







     //MUESTRAS
     public function Samples(Request $request, $id, $muestra)
     {

        $recepciones     = CarozosRecepcion::find($id);
        $muestraFisrt    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $calibres        = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->get();
        $calibresCount   = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '>', 0)->count();


        // $calibresCountTotal       = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $calibresCountMuestra     = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('peso_fruto', '!=', NULL)->count();
        $precalibreCountFind      = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('precalibre_check', 1)->count();
        $precalibreSum            = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('precalibre_check', 1)->sum('peso_fruto');


        //DESCUENTO PARA PRE CALIBRE
        if($calibresCountMuestra == $muestraFisrt->frutos_muestra){

            if($calibresCountMuestra > 0){

                $porcentPrecalibreCheck              = $precalibreCountFind*100/$calibresCountMuestra;

                $muestraFisrt->precalibre            = $precalibreCountFind;
                $muestraFisrt->precalibre_porcent    = $porcentPrecalibreCheck;
                $muestraFisrt->save();


                 //Suma Defectos Calidad
                 $sumaCalidadFrutos = $muestraFisrt->falta_cubrimiento+$muestraFisrt->deformes+$muestraFisrt->manchas+$muestraFisrt->golpe_sol+$muestraFisrt->russet+
                 $muestraFisrt->precalibre+$muestraFisrt->roce+$muestraFisrt->fondo_verde+$muestraFisrt->virosis+$muestraFisrt->goma_externa+$muestraFisrt->inking+
                 $muestraFisrt->otros_calidad;

                 $sumaCalidadPorcent = $muestraFisrt->falta_cubrimiento_porcent+$muestraFisrt->deformes_porcent+$muestraFisrt->manchas_porcent+$muestraFisrt->golpe_sol_porcent+
                 $muestraFisrt->russet_porcent+$muestraFisrt->precalibre_porcent+$muestraFisrt->roce_porcent+$muestraFisrt->fondo_verde_porcent+$muestraFisrt->virosis_porcent+
                 $muestraFisrt->goma_externa_porcent+$muestraFisrt->inking_porcent+$muestraFisrt->otros_calidad_porcent;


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
        $calibresResult    = CarozosRecepcionCalibre::groupBy('calibre', 'numero_orden')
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


            $calibresCountFind       = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('calibre', $calRes->calibre)->count();

            if($calibresCount > 0){
                $porcentCalibre   = $calibresCountFind*100/$calibresCount;
            } else {
                $porcentCalibre   = 0;
            }

            $dataCalibres['labelCal'][]     = $calRes->calibre;
            $dataCalibres['dataCal'][]      = $porcentCalibre;

        }

        $dataCalibres['dataCalibres'] = json_encode($dataCalibres);





         return view('Carozos.Recepciones.CalibresMuestras', $dataCalibres)
             ->with('recepciones', $recepciones)
             ->with('muestraFisrt', $muestraFisrt)
             ->with('calibres', $calibres)
             ->with('calibresCount', $calibresCount)
             ->with('calibresResult', $calibresResult);



     }











     //UPDATE
     public function Update(Request $request)
     {


         $recepciones     = CarozosRecepcion::find($request->recepcion_id);
         $muestraFisrt    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero)->first();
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



         DB::table('carozos_recepciones_calibres')->where('id', $request->muestra[$key])->update($update);


     }




     return back()
        ->with('Update-registro', 'ok');

    }






     //DELETE
     public function Delete($id)
     {

         $muestras = CarozosRecepcionCalibre::find($id);
         $muestras->delete();


         return back()
             ->with('Delete-toats', 'ok');

     }








     //ELIMINAR TODO
     public function AllDelete(Request $request)
     {

        $recepciones     = CarozosRecepcion::find($request->recepcion_id);
        $muestras        = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->get();

        foreach($muestras as $item){

            $muestraFind = CarozosRecepcionCalibre::find($item->id);
            $muestraFind->delete();

        }


        return back()
            ->with('Delete-registro', 'ok');
     }






}
