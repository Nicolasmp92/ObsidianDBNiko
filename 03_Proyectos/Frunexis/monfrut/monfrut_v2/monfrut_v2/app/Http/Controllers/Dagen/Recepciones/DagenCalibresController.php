<?php

namespace App\Http\Controllers\Dagen\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Dagen\Recepciones\DagenRecepcion;
use App\Models\Dagen\Recepciones\DagenRecepcionCalibre;
use App\Models\Dagen\Recepciones\DagenRecepcionMuestra;
use App\Models\Especies\Calibre;
use Illuminate\Http\Request;

class DagenCalibresController extends Controller
{



    public function __construct()
    {

        $this->middleware('auth');

    }






    //GUARDAR
    public function Save(Request $request, $id)
    {


        $recepciones        = DagenRecepcion::find($id);
        $numero             = $request->numero_muestra;
        $muestra            = $request->numero_muestra;
        $muestraFisrt       = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $numero)->first();
        $calibreFind        = Calibre::find($request->calibre_id);
        $sumaPesos          = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $numero)->sum('peso_frutos');
        $sumaPesosFinal     = $sumaPesos+$request->peso_frutos;


        $calibreExist    = DagenRecepcionCalibre::where('calibre_id', $calibreFind->id)->where('recepcion_id', $recepciones->id)->where('numero', $numero)->count();

        if($calibreExist > 0){

            return response()->json([
                'status'=> 300,
            ]);

        } else if($sumaPesosFinal > $muestraFisrt->peso_muestra){

            return response()->json([
                'status'=> 320,
            ]);

        } else {

            $calibres = new DagenRecepcionCalibre();

            $calibres->temporada                 = $recepciones->temporada;
            $calibres->codigo                    = $recepciones->codigo;
            $calibres->exportadora_id            = $recepciones->exportadora_id;
            $calibres->exportadora               = $recepciones->exportadora;
            $calibres->productor_id              = $recepciones->productor_id;
            $calibres->productor                 = $recepciones->productor;
            $calibres->campo_id                  = $recepciones->campo_id;
            $calibres->campo                     = $recepciones->campo;
            $calibres->csg                       = $recepciones->csg;
            $calibres->especie_id                = $recepciones->especie_id;
            $calibres->especie                   = $recepciones->especie;
            $calibres->variedad_id               = $recepciones->variedad_id;
            $calibres->variedad                  = $recepciones->variedad;
            $calibres->fecha_cosecha             = $recepciones->fecha_cosecha;
            $calibres->fecha_recepcion           = $recepciones->fecha_recepcion;
            $calibres->fecha_inspeccion          = $recepciones->fecha_inspeccion;
            $calibres->lote                      = $recepciones->lote;
            $calibres->guia                      = $recepciones->guia;
            $calibres->bins                      = $recepciones->bins;
            $calibres->sdp                       = $recepciones->sdp;
            $calibres->planta                    = $recepciones->planta;

            //CALIBRE
            $calibres->numero                    = $numero;
            $calibres->numero_orden              = $calibreFind->numero_orden;
            $calibres->calibre                   = $calibreFind->nombre;
            $calibres->calibre_id                = $calibreFind->id;
            $calibres->peso_frutos               = $request->peso_frutos;
            $calibres->porcentaje                = $request->porcentaje;
            $calibres->recepcion_id              = $recepciones->id;
            $calibres->save();


            if($calibreFind->nombre == 'PRECALIBRE'){

                $exportable             = $muestraFisrt->exportable-$request->peso_frutos;
                $exportablePorcent      = $muestraFisrt->exportable_porcent-$request->porcentaje;
                $sumCalidad             = $muestraFisrt->sum_calidad+$request->peso_frutos;
                $sumCalidadPorcent      = $muestraFisrt->sum_calidad_porcent+$request->porcentaje;
                $comercial              = $muestraFisrt->comercial+$request->peso_frutos;
                $comercialPorcent       = $muestraFisrt->comercial_porcent+$request->porcentaje;

                $muestraFisrt->exportable               = $exportable;
                $muestraFisrt->exportable_porcent       = $exportablePorcent;
                $muestraFisrt->comercial                = $comercial;
                $muestraFisrt->comercial_porcent        = $comercialPorcent;
                $muestraFisrt->sum_calidad              = $sumCalidad;
                $muestraFisrt->sum_calidad_porcent      = $sumCalidadPorcent;
                $muestraFisrt->save();


                $muestraFisrt->pre_calibre                = $request->peso_frutos;
                $muestraFisrt->pre_calibre_porcent        = $request->porcentaje;
                $muestraFisrt->save();



                //NOTA REPORTE
                //NOTA A
                if($muestraFisrt->fondo_verde_porcent >= 0 && $muestraFisrt->fondo_verde_porcent  <= 15.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->cuerudo_severo_porcent >= 0 && $muestraFisrt->cuerudo_severo_porcent  <= 10.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->falta_cubrimiento_porcent >= 0 && $muestraFisrt->falta_cubrimiento_porcent  <= 20.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->deformes_porcent >= 0 && $muestraFisrt->deformes_porcent  <= 20.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->dobles_porcent >= 0 && $muestraFisrt->dobles_porcent  <= 15.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->manchas_porcent >= 0 && $muestraFisrt->manchas_porcent  <= 15.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->roce_porcent >= 0 && $muestraFisrt->roce_porcent  <= 15.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->golpe_sol_porcent >= 0 && $muestraFisrt->golpe_sol_porcent  <= 15.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->russet_porcent >= 0 && $muestraFisrt->russet_porcent  <= 20.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->pre_calibre_porcent >= 0 && $muestraFisrt->pre_calibre_porcent  <= 10.0){
                    $notaCalidad = 'A';
                } else if($muestraFisrt->goma_externa_porcent >= 0 && $muestraFisrt->goma_externa_porcent  <= 1.0){
                    $notaCalidad = 'A';
                }

                //NOTA 2
                if($muestraFisrt->fondo_verde_porcent >= 15.0001 && $muestraFisrt->fondo_verde_porcent  <= 20.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->cuerudo_severo_porcent >= 10.0001 && $muestraFisrt->cuerudo_severo_porcent  <= 15.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->falta_cubrimiento_porcent >= 20.0001 && $muestraFisrt->falta_cubrimiento_porcent  <= 25.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->deformes_porcent >= 20.0001 && $muestraFisrt->deformes_porcent  <= 25.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->dobles_porcent >= 15.0001 && $muestraFisrt->dobles_porcent  <= 20.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->manchas_porcent >= 15.0001 && $muestraFisrt->manchas_porcent  <= 20.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->roce_porcent >= 15.0001 && $muestraFisrt->roce_porcent  <= 20.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->golpe_sol_porcent >= 15.0001 && $muestraFisrt->golpe_sol_porcent  <= 20.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->russet_porcent >= 20.0001 && $muestraFisrt->russet_porcent  <= 25.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->pre_calibre_porcent >= 10.0001 && $muestraFisrt->pre_calibre_porcent  <= 15.0){
                    $notaCalidad = 'B';
                } else if($muestraFisrt->goma_externa_porcent >= 1.0001 && $muestraFisrt->goma_externa_porcent  <= 3.0){
                    $notaCalidad = 'B';
                }

                //NOTA C
                if($muestraFisrt->fondo_verde_porcent >= 20.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->cuerudo_severo_porcent >= 15.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->falta_cubrimiento_porcent >= 25.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->deformes_porcent >= 25.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->dobles_porcent >= 20.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->manchas_porcent >= 20.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->roce_porcent >= 20.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->golpe_sol_porcent >= 20.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->russet_porcent >= 25.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->pre_calibre_porcent >= 15.0001){
                    $notaCalidad = 'C';
                } else if($muestraFisrt->goma_externa_porcent >= 3.0001){
                    $notaCalidad = 'C';
                }

                $muestraFisrt->nota_calidad         = $notaCalidad;
                $muestraFisrt->save();


            }



            return response()->json([
                'status'=> 200,
            ]);


        }




    }








    //SHOW
    public function Show($id, $muestra)
    {



        $recepciones        = DagenRecepcion::find($id);
        $muestraFisrt       = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $numero             = $muestraFisrt->numero;


        $calibresMuestra    = DagenRecepcionCalibre::orderBy('porcentaje', 'Desc')->where('recepcion_id', $recepciones->id)->where('numero', $numero)->get();
        $calibresCount      = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $numero)->count();

        //RESULTADOS MUESTRA CALIBRES
        $PesoMuestra            = $muestraFisrt->peso_muestra;
        $PesoMuestraEvaluada    = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $numero)->sum('peso_frutos');
        $PorcentEval            = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $numero)->sum('porcentaje');
        $PorcentEvaluado        = number_format($PorcentEval);


        //dataCalibres
        $dataCalibres      = [];

        foreach($calibresMuestra as $calRes){

        if($muestraFisrt->peso_muestra > 0){
            $porcentaje = $calRes->peso_frutos*100/$muestraFisrt->peso_muestra;
        } else {
            $porcentaje = 0;
        }


                $dataCalibres['CalLabel'][]        = $calRes->calibre;
                $dataCalibres['CalPorcent'][]      = $porcentaje;

        }

        $dataCalibres['dataCalibres'] = json_encode($dataCalibres);


        $notaCalidad          = $muestraFisrt->nota_calidad;
        $notaCondicion        = $muestraFisrt->nota_condicion;
        $estimadoExportacion  = $muestraFisrt->exportable_porcent;

        $Precalibre          = $muestraFisrt->pre_calibre;
        $PrecalibrePorcent   = $muestraFisrt->pre_calibre_porcent;
        $SumaCalidadPorcent  = $muestraFisrt->sum_calidad_porcent;
        $ExportablePorcent   = $muestraFisrt->exportable_porcent;
        $ComercialPorcent    = $muestraFisrt->comercial_porcent;





            return response()->json([
                'recepciones'          => $recepciones,
                'numero'               => $numero,
                'calibresMuestra'      => $calibresMuestra,
                'calibresCount'        => $calibresCount,
                'dataCalibres'         => $dataCalibres,
                'PesoMuestra'          => $PesoMuestra,
                'PesoMuestraEvaluada'  => $PesoMuestraEvaluada,
                'PorcentEvaluado'      => $PorcentEvaluado,
                'notaCalidad'          => $notaCalidad,
                'notaCondicion'        => $notaCondicion,
                'estimadoExportacion'  => $estimadoExportacion,
                'Precalibre'           => $Precalibre,
                'PrecalibrePorcent'    => $PrecalibrePorcent,
                'SumaCalidadPorcent'   => $SumaCalidadPorcent,
                'ExportablePorcent'    => $ExportablePorcent,
                'ComercialPorcent'     => $ComercialPorcent,

            ]);






    }







    //DIAMETROS
    public function Diametros($id)
    {

        $calibreFind = Calibre::find($id);

        return response()->json([
            'calibreFind'          => $calibreFind,

        ]);


    }













    //DELETE
    public function Delete($id, $recep, $muestra)
    {

        $calibres           = DagenRecepcionCalibre::find($id);
        $recepciones        = DagenRecepcion::find($recep);
        $muestraFisrt       = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestra            = $muestraFisrt->numero;


        if($calibres->calibre == 'PRECALIBRE'){

            $exportable             = $muestraFisrt->exportable+$muestraFisrt->pre_calibre;
            $exportablePorcent      = $muestraFisrt->exportable_porcent+$muestraFisrt->pre_calibre_porcent;
            $sumCalidad             = $muestraFisrt->sum_calidad-$muestraFisrt->pre_calibre;
            $sumCalidadPorcent      = $muestraFisrt->sum_calidad_porcent-$muestraFisrt->pre_calibre_porcent;
            $comercial              = $muestraFisrt->comercial-$muestraFisrt->pre_calibre;
            $comercialPorcent       = $muestraFisrt->comercial_porcent-$muestraFisrt->pre_calibre_porcent;

            $muestraFisrt->exportable               = $exportable;
            $muestraFisrt->exportable_porcent       = $exportablePorcent;
            $muestraFisrt->comercial                = $comercial;
            $muestraFisrt->comercial_porcent        = $comercialPorcent;
            $muestraFisrt->sum_calidad              = $sumCalidad;
            $muestraFisrt->sum_calidad_porcent      = $sumCalidadPorcent;
            $muestraFisrt->save();


            $muestraFisrt->pre_calibre                = NULL;
            $muestraFisrt->pre_calibre_porcent        = 0.00;
            $muestraFisrt->save();

            //NOTA REPORTE
            //NOTA A
            if($muestraFisrt->fondo_verde_porcent >= 0 && $muestraFisrt->fondo_verde_porcent  <= 15.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->cuerudo_severo_porcent >= 0 && $muestraFisrt->cuerudo_severo_porcent  <= 10.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->falta_cubrimiento_porcent >= 0 && $muestraFisrt->falta_cubrimiento_porcent  <= 20.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->deformes_porcent >= 0 && $muestraFisrt->deformes_porcent  <= 20.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->dobles_porcent >= 0 && $muestraFisrt->dobles_porcent  <= 15.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->manchas_porcent >= 0 && $muestraFisrt->manchas_porcent  <= 15.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->roce_porcent >= 0 && $muestraFisrt->roce_porcent  <= 15.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->golpe_sol_porcent >= 0 && $muestraFisrt->golpe_sol_porcent  <= 15.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->russet_porcent >= 0 && $muestraFisrt->russet_porcent  <= 20.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->pre_calibre_porcent >= 0 && $muestraFisrt->pre_calibre_porcent  <= 10.0){
                $notaCalidad = 'A';
            } else if($muestraFisrt->goma_externa_porcent >= 0 && $muestraFisrt->goma_externa_porcent  <= 1.0){
                $notaCalidad = 'A';
            }

            //NOTA 2
            if($muestraFisrt->fondo_verde_porcent >= 15.0001 && $muestraFisrt->fondo_verde_porcent  <= 20.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->cuerudo_severo_porcent >= 10.0001 && $muestraFisrt->cuerudo_severo_porcent  <= 15.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->falta_cubrimiento_porcent >= 20.0001 && $muestraFisrt->falta_cubrimiento_porcent  <= 25.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->deformes_porcent >= 20.0001 && $muestraFisrt->deformes_porcent  <= 25.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->dobles_porcent >= 15.0001 && $muestraFisrt->dobles_porcent  <= 20.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->manchas_porcent >= 15.0001 && $muestraFisrt->manchas_porcent  <= 20.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->roce_porcent >= 15.0001 && $muestraFisrt->roce_porcent  <= 20.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->golpe_sol_porcent >= 15.0001 && $muestraFisrt->golpe_sol_porcent  <= 20.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->russet_porcent >= 20.0001 && $muestraFisrt->russet_porcent  <= 25.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->pre_calibre_porcent >= 10.0001 && $muestraFisrt->pre_calibre_porcent  <= 15.0){
                $notaCalidad = 'B';
            } else if($muestraFisrt->goma_externa_porcent >= 1.0001 && $muestraFisrt->goma_externa_porcent  <= 3.0){
                $notaCalidad = 'B';
            }

            //NOTA C
            if($muestraFisrt->fondo_verde_porcent >= 20.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->cuerudo_severo_porcent >= 15.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->falta_cubrimiento_porcent >= 25.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->deformes_porcent >= 25.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->dobles_porcent >= 20.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->manchas_porcent >= 20.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->roce_porcent >= 20.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->golpe_sol_porcent >= 20.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->russet_porcent >= 25.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->pre_calibre_porcent >= 15.0001){
                $notaCalidad = 'C';
            } else if($muestraFisrt->goma_externa_porcent >= 3.0001){
                $notaCalidad = 'C';
            }

                $muestraFisrt->nota_calidad         = $notaCalidad;
                $muestraFisrt->save();


        }


        $calibres->delete();


        return response()->json([
            'status'=> 200,
        ]);


    }




}
