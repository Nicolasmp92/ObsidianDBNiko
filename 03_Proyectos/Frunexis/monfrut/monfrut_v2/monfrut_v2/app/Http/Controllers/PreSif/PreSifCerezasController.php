<?php

namespace App\Http\Controllers\PreSif;

use App\Exports\PreSif\PreSifCerezasExport;
use App\Http\Controllers\Controller;
use App\Models\Cerezas\Recepciones\CerezasRecepcion;
use App\Models\Cerezas\Recepciones\CerezasRecepcionCalibre;
use App\Models\Cerezas\Recepciones\CerezasRecepcionColor;
use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
use App\Models\Especies\Calibre;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\PreSif\CerezasPreSif;
use App\Models\PreSif\CerezasPreSifDetalle;
use App\Models\Productores\Productor;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PreSifCerezasController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }




    //INDEX
    public function Index()
    {


        //Temporada
        $temporada                 = UsoTemporada::find(1);
        $fromDate                  = $temporada->fecha_inicio;
        $toDate                    = $temporada->fecha_termino;


        $recepciones               = CerezasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->orderBy('fecha_recepcion', 'Desc')->get();



        return view('PreSif.Cerezas.Index')
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('recepciones', $recepciones);


    }







    //SAVE
    public function Save(Request $request)
    {

        $turnoExist = CerezasPreSif::where('fecha_proceso', $request->fecha_proceso)->where('turno', $request->turno)->count();
        $fecha      = Carbon::now();




        $presif = new CerezasPreSif();
        $presif->fecha_proceso     = $fecha->format('Y-m-d');
        $presif->turno             = $request->turno;
        $presif->save();



        $registros = $request->pre_sif;



        foreach($registros as $item){


            $lotes                     = CerezasRecepcionMuestra::where('recepcion_id', $item)->where('numero', 1)->get();



            foreach($lotes as $key){

                $muestraRecepcion       = CerezasRecepcionMuestra::where('id', $key->id)->first();
                $recepcion              = CerezasRecepcion::find($muestraRecepcion->recepcion_id);

                $productorFind          = Productor::find($muestraRecepcion->productor_id);
                $variedadFind           = Variedad::find($muestraRecepcion->variedad_id);
                $exportadorFind         = Exportadora::find($muestraRecepcion->exportadora_id);

                //Colores
                $faltaColor             = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'FALTA DE COLOR')->sum('porcentaje');
                $rojoClaro              = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'ROJO CLARO')->sum('porcentaje');
                $rojo                   = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'ROJO')->sum('porcentaje');
                $rojoCaoba              = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'ROJO CAOBA')->sum('porcentaje');
                $Caoba                  = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'CAOBA')->sum('porcentaje');
                $Regina                 = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'REGINA')->sum('porcentaje');
                $CaobaOscuro            = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $Negro                  = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'NEGRO')->sum('porcentaje');


                //Calibres
                $precalibre             = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('calibre', 'PRECALIBRE')->sum('porcentaje');
                $cal_l                  = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', 'L')->sum('porcentaje');
                $cal_xl                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', 'XL')->sum('porcentaje');
                $cal_j                  = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', 'J')->sum('porcentaje');
                $cal_2j                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', '2J')->sum('porcentaje');
                $cal_3j                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', '3J')->sum('porcentaje');
                $cal_4j                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', '4J')->sum('porcentaje');
                $cal_5j                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', '5J')->sum('porcentaje');


                //Defectos
                $blandos             = $muestraRecepcion->blandos_porcent;
                $machucones          = $muestraRecepcion->machucon_porcent;
                $danoPajaros         = $muestraRecepcion->dano_pajaro_porcent;
                $patiduraSuturas     = $muestraRecepcion->partiduras_porcent+$muestraRecepcion->sutura_completa_porcent;
                $pudriciones         = $muestraRecepcion->pudricion_porcent;





                $presifDetalle = new CerezasPreSifDetalle();

                $presifDetalle->fecha_proceso              = $presif->fecha_proceso;
                $presifDetalle->turno                      = $presif->turno;
                $presifDetalle->hora                       = $muestraRecepcion->hora;
                $presifDetalle->lote                       = $muestraRecepcion->lote;
                $presifDetalle->exportable                 = $muestraRecepcion->exportable_porcent;
                $presifDetalle->totes                      = $recepcion->totes;
                $presifDetalle->nota_segregacion           = $muestraRecepcion->nota_segregacion;
                $presifDetalle->exportador                 = $exportadorFind->nombre;
                $presifDetalle->productor                  = $productorFind->razon_social;
                $presifDetalle->csg                        = $muestraRecepcion->csg;
                $presifDetalle->variedad                   = $variedadFind->nombre;



                $presifDetalle->falta_color                = $faltaColor;
                $presifDetalle->rojo_claro                 = $rojoClaro;
                $presifDetalle->rojo                       = $rojo;
                $presifDetalle->rojo_caoba                 = $rojoCaoba;
                $presifDetalle->caoba                      = $Caoba;
                $presifDetalle->regina                     = $Regina;
                $presifDetalle->caoba_oscuro               = $CaobaOscuro;
                $presifDetalle->negro                      = $Negro;
                $presifDetalle->precalibre                 = $precalibre;
                $presifDetalle->cal_l                      = $cal_l;
                $presifDetalle->cal_xl                     = $cal_xl;
                $presifDetalle->cal_j                      = $cal_j;
                $presifDetalle->cal_2j                     = $cal_2j;
                $presifDetalle->cal_3j                     = $cal_3j;
                $presifDetalle->cal_4j                     = $cal_4j;
                $presifDetalle->cal_5j                     = $cal_5j;
                $presifDetalle->frutos_blandos             = $blandos;
                $presifDetalle->machucones                 = $machucones;
                $presifDetalle->dano_pajaros               = $danoPajaros;
                $presifDetalle->partiduras                 = $patiduraSuturas;
                $presifDetalle->pudriciones                = $pudriciones;

                $presifDetalle->recepcion_id               = $muestraRecepcion->recepcion_id;
                $presifDetalle->presif_id                  = $presif->id;
                $presifDetalle->save();



            }


        }




        return redirect()->route('preSif.cerezas.detalle', $presif->id)
            ->with('Guardar-registro', 'ok');




    }






    //DETALLES
    public function Detalle($id)
    {

        $preSif          = CerezasPreSif::find($id);
        $presifDetalle   = CerezasPreSifDetalle::where('presif_id', $preSif->id)->orderBy('proceso')->get();



        //Temporada
        $temporada             = UsoTemporada::find(1);
        $fromDate              = $temporada->fecha_inicio;
        $toDate                = $temporada->fecha_termino;

        $recepciones           = CerezasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->orderBy('fecha_recepcion', 'Desc')->get();




        return view('PreSif.Cerezas.Detalle')
            ->with('preSif', $preSif)
            ->with('presifDetalle', $presifDetalle)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('recepciones', $recepciones);

    }






    //DETALLES UPDATE
    public function DetalleUpdate(Request $request, $id)
    {

        $preSif = CerezasPreSif::find($id);
        $preSif->fecha_proceso      = $request->fecha_proceso;
        $preSif->turno              = $request->turno;
        $preSif->save();



        foreach($request->ids as $key => $items){


            $update['id']                                = $request->ids[$key];
            $update['proceso']                           = $request->destino[$key];
            $update['fecha_proceso']                     = $preSif->fecha_proceso;
            $update['turno']                             = $preSif->turno;


            DB::table('cerezas_pre_sif_detalles')->where('id', $request->ids[$key])->update($update);

        }


        return back()
            ->with('Update-registro', 'ok');
    }








    //DETALLE DELETE
    public function DetalleDelete($id)
    {
        $presifDetalle   = CerezasPreSifDetalle::find($id);
        $presifDetalle->delete();



        return back()
            ->with('Delete-Toast', 'ok');
    }







    //EXPORT EXCEL
    public function ExportExcel($id)
    {

        $preSif = CerezasPreSif::find($id);

        return Excel::download(new PreSifCerezasExport($preSif), 'Pre SIF Cerezas - Monfrut.xlsx');

    }








    //EXPORT EXCEL
    public function ExportPDF($id)
    {

         $preSif           = CerezasPreSif::find($id);
         $presifDetalle   = CerezasPreSifDetalle::where('presif_id', $preSif->id)->orderBy('proceso')->get();
         $fecha           = Carbon::now();


         $pdf = PDF::loadView('PreSif.Cerezas.PDFPreSif',
             compact(
                 'fecha',
                 'preSif',
                 'presifDetalle',

             ));

             $pdf->set_option('isRemoteEnabled', true);
             $pdf->set_option('defaultFont', 'sans-serif');
             $pdf->setPaper('LETTER', 'landscape');
             $pdf->set_option('dpi', 150);


             return $pdf->stream('Lotes Recepción Cerezas - Monfrut.Pdf');

    }








     //LISTA PRE SIF
     public function RegistrosPreSif()
     {
         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;



         $preSif             = CerezasPreSif::whereBetween('fecha_proceso', [$fromDate, $toDate])->orderBy('fecha_proceso', 'Desc')->get();


         return view('PreSif.Cerezas.RegistrosPreSif')
             ->with('preSif', $preSif);

     }







     //DELETE PRE SIF
     public function RegistrosPreSifDelete($id)
     {

         $preSif = CerezasPreSif::find($id);
         $preSif->delete();


         return back()
             ->with('Delete-registro', 'ok');
     }














     //***************************GUARDAR NUEVOS LOTES************************************ */
     public function LotesNewSave(Request $request, $id)
    {

            $preSifFind  = CerezasPreSif::find($id);
            $preSifFind->fecha_proceso     = $preSifFind->fecha_proceso;
            $preSifFind->turno             = $preSifFind->turno;
            $preSifFind->save();



            $registros = $request->pre_sif;



            foreach($registros as $item){


                $lotes                 = CerezasRecepcionMuestra::where('recepcion_id', $item)->where('numero', 1)->get();

                foreach($lotes as $key){

                    $muestraRecepcion       = CerezasRecepcionMuestra::where('id', $key->id)->first();
                    $recepcion              = CerezasRecepcion::find($muestraRecepcion->recepcion_id);

                    $productorFind          = Productor::find($muestraRecepcion->productor_id);
                    $variedadFind           = Variedad::find($muestraRecepcion->variedad_id);
                    $exportadorFind         = Exportadora::find($muestraRecepcion->exportadora_id);

                    //Colores
                    $faltaColor             = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'FALTA DE COLOR')->sum('porcentaje');
                    $rojoClaro              = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'ROJO CLARO')->sum('porcentaje');
                    $rojo                   = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'ROJO')->sum('porcentaje');
                    $rojoCaoba              = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'ROJO CAOBA')->sum('porcentaje');
                    $Caoba                  = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'CAOBA')->sum('porcentaje');
                    $Regina                 = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'REGINA')->sum('porcentaje');
                    $CaobaOscuro            = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                    $Negro                  = CerezasRecepcionColor::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('color', 'NEGRO')->sum('porcentaje');


                    //Calibres
                    $precalibre             = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('calibre', 'PRECALIBRE')->sum('porcentaje');
                    $cal_l                  = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', 'L')->sum('porcentaje');
                    $cal_xl                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', 'XL')->sum('porcentaje');
                    $cal_j                  = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', 'J')->sum('porcentaje');
                    $cal_2j                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', '2J')->sum('porcentaje');
                    $cal_3j                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', '3J')->sum('porcentaje');
                    $cal_4j                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', '4J')->sum('porcentaje');
                    $cal_5j                 = CerezasRecepcionCalibre::where('recepcion_id', $key->recepcion_id)->where('numero', 1)->where('serie', '5J')->sum('porcentaje');


                    //Defectos
                    $blandos             = $muestraRecepcion->blandos_porcent;
                    $machucones          = $muestraRecepcion->machucon_porcent;
                    $danoPajaros         = $muestraRecepcion->dano_pajaro_porcent;
                    $patiduraSuturas     = $muestraRecepcion->partiduras_porcent+$muestraRecepcion->sutura_completa_porcent;
                    $pudriciones         = $muestraRecepcion->pudricion_porcent;





                    $presifDetalle = new CerezasPreSifDetalle();

                    $presifDetalle->fecha_proceso              = $preSifFind->fecha_proceso;
                    $presifDetalle->turno                      = $preSifFind->turno;
                    $presifDetalle->hora                       = $muestraRecepcion->hora;
                    $presifDetalle->lote                       = $muestraRecepcion->lote;
                    $presifDetalle->exportable                 = $muestraRecepcion->exportable_porcent;
                    $presifDetalle->totes                      = $recepcion->totes;
                    $presifDetalle->nota_segregacion           = $muestraRecepcion->nota_segregacion;
                    $presifDetalle->exportador                 = $exportadorFind->nombre;
                    $presifDetalle->productor                  = $productorFind->razon_social;
                    $presifDetalle->csg                        = $muestraRecepcion->csg;
                    $presifDetalle->variedad                   = $variedadFind->nombre;



                    $presifDetalle->falta_color                = $faltaColor;
                    $presifDetalle->rojo_claro                 = $rojoClaro;
                    $presifDetalle->rojo                       = $rojo;
                    $presifDetalle->rojo_caoba                 = $rojoCaoba;
                    $presifDetalle->caoba                      = $Caoba;
                    $presifDetalle->regina                     = $Regina;
                    $presifDetalle->caoba_oscuro               = $CaobaOscuro;
                    $presifDetalle->negro                      = $Negro;
                    $presifDetalle->precalibre                 = $precalibre;
                    $presifDetalle->cal_l                      = $cal_l;
                    $presifDetalle->cal_xl                     = $cal_xl;
                    $presifDetalle->cal_j                      = $cal_j;
                    $presifDetalle->cal_2j                     = $cal_2j;
                    $presifDetalle->cal_3j                     = $cal_3j;
                    $presifDetalle->cal_4j                     = $cal_4j;
                    $presifDetalle->cal_5j                     = $cal_5j;
                    $presifDetalle->frutos_blandos             = $blandos;
                    $presifDetalle->machucones                 = $machucones;
                    $presifDetalle->dano_pajaros               = $danoPajaros;
                    $presifDetalle->partiduras                 = $patiduraSuturas;
                    $presifDetalle->pudriciones                = $pudriciones;

                    $presifDetalle->recepcion_id               = $muestraRecepcion->recepcion_id;
                    $presifDetalle->presif_id                  = $preSifFind->id;
                    $presifDetalle->save();



                }


            }



            return redirect()->route('preSif.cerezas.detalle', $preSifFind->id)
                ->with('Guardar-registro', 'ok');

    }














}
