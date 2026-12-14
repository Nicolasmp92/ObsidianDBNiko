<?php

namespace App\Http\Controllers\PreSif;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Recepciones\CarozosRecepcion;
use App\Models\Carozos\Recepciones\CarozosRecepcionCalibre;
use App\Models\Carozos\Recepciones\CarozosRecepcionMuestra;
use App\Models\Data\Inspector;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PreSifCarozosController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }







    //INDEX RECEPCIONES
    public function Index(Request $request)
    {


        //Temporada
        $temporada          = UsoTemporada::find(1);
        if($request->start_date == ""){
            $fromDate           = $temporada->fecha_inicio;
            $toDate             = $temporada->fecha_termino;
        } else {
            $fromDate           = $request->start_date;
            $toDate             = $request->end_date;
        }


        $exportadoras        = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $productores         = Productor::where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('estado', 'Activo')->get();


         //Request
         $RequestProductores            = $request->productor_id;
         $RequestCSG                    = $request->csg;
         $RequestVariedades             = $request->variedad_id;
         $RequestEspecies               = $request->especie_id;
         $RequestExportadoras           = $request->exportadora_id;
         $RequestLotes                  = $request->lote;
         $RequestGuias                  = $request->guia;


        $recepciones   = CarozosRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('numero', 1)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Especies($RequestEspecies)
            ->Exportadoras($RequestExportadoras)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(15);





       return view('PreSif.Carozos.Index')
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('recepciones', $recepciones)
            ->with('inspectores', $inspectores)
            ->with('csgList', $csgList);


    }








    //INFORME PDF
    public function InformePDF($id)
    {

        $fecha         = Carbon::now();
        $muestras      = CarozosRecepcionMuestra::find($id);
        $recepciones   = CarozosRecepcion::find($muestras->recepcion_id);





        //************************CALIBRES POR DETALLE********************************************* */
        $calibresResult    = CarozosRecepcionCalibre::groupBy('calibre', 'numero_orden')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestras->numero)
            ->where('calibre', '!=', null)
            ->select([
                DB::raw("COUNT(`calibre`) AS `numero_calibres`"),
                'calibre', 'numero_orden'
            ])
            ->orderBy('numero_orden')
            ->get();


        $calibresCount         = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestras->numero)->where('peso_fruto', '>', 0)->count();


        $labelCalDetalle = [];
        $dataCalDetalle  = [];

        foreach($calibresResult as $item){

          $calibresCountFind       = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestras->numero)->where('calibre', $item->calibre)->count();

          if($calibresCount > 0){
              $porcentCalibre   = $calibresCountFind*100/$calibresCount;
          } else {
              $porcentCalibre   = 0;
          }


          $labelCalDetalle[]     = $item->calibre;
          $dataCalDetalle[]      = $porcentCalibre;


        }




      //GRAFICA CALIBRE
      $chartDataCalibresDetalle = [
          'type' => 'bar', // Tipo de gráfico (puede ser 'line', 'pie', etc.)
          'data' => [
              'labels' => $labelCalDetalle,
              'datasets' => [
                  [
                      'label' => 'Calibres',
                      'data' => $dataCalDetalle,
                      'backgroundColor' => 'rgba(65, 127, 135)',
                      'borderWidth' => 1,
                  ],
              ],
          ],
          'options' => [
              'plugins' => [
                  'legend' => [
                      'display' => true,
                  ],
              ],
          ],
      ];


      $chartConfigJsonDetalle = json_encode($chartDataCalibresDetalle);

      // URL de QuickChart para generar el gráfico
      $graficaCalibres = 'https://quickchart.io/chart?c='.urlencode($chartConfigJsonDetalle);







        //NOTA FINAL REPORTE
         //Muestras Calidad
         $FaltaColor                    = $muestras->falta_cubrimiento_porcent;
         $Deformes                      = $muestras->deformes_porcent;
         $Manchas                       = $muestras->manchas_porcent;
         $GolpeSol                      = $muestras->golpe_sol_porcent;
         $Russet                        = $muestras->russet_porcent;
         $Precalibre                    = $muestras->precalibre_porcent;
         $Roce                          = $muestras->roce_porcent;
         $FondoVerde                    = $muestras->fondo_verde_porcent;
         $Virosis                       = $muestras->virosis_porcent;
         $GomaExterna                   = $muestras->goma_externa_porcent;
         $Inking                        = $muestras->inking_porcent;
         $OtrosCalidad                  = $muestras->otros_calidad_porcent;
         $SumCalidad                    = $muestras->sum_calidad_porcent;




        //Muestras Condición
         $ChanchitoBlanco               = $muestras->chanchito_blanco_porcent;
         $DanoPolilla                   = $muestras->dano_polilla_porcent;
         $Deshidratacion                = $muestras->deshidratacion_porcent;
         $Escamas                       = $muestras->escamas_porcent;
         $HeridasAbiertas               = $muestras->heridas_porcent;
         $HeridasCicatrizadas           = $muestras->heridas_cicatrizadas_porcent;
         $Machucones                    = $muestras->machucones_porcent;
         $Pudricion                     = $muestras->pudricion_porcent;
         $Residuos                      = $muestras->residuos_productos_porcent;
         $FrutaBlanda                   = $muestras->fruta_blanda_porcent;
         $DesgarroPeduncular            = $muestras->desgarro_peduncular_porcent;
         $QuemaduraSol                  = $muestras->quemadura_sol_porcent;
         $CarozoPartido                 = $muestras->carozo_partido_porcent;
         $GrietaCrecimiento             = $muestras->grieta_crecimiento_porcent;
         $DanoTrips                     = $muestras->dano_trips_porcent;
         $HombrosBlandos                = $muestras->hombros_blandos_porcent;
         $PuntaBlanda                   = $muestras->punta_blanda_porcent;
         $SuturaAbierta                 = $muestras->sutura_abierta_porcent;
         $OtrosCondicion                = $muestras->otros_condicion_porcent;
         $SumCondicion                  = $muestras->sum_condicion_porcent;





             $DefectsChunk = collect(
             [
                //Calidad
                'Falta de Color'     => $FaltaColor,
                'Deformes'           => $Deformes,
                'Manchas'            => $Manchas,
                'Golpe de Sol'       => $GolpeSol,
                'Russet'             => $Russet,
                'Precalibre'         => $Precalibre,
                'Roce'               => $Roce,
                'Fondo Verde'        => $FondoVerde,
                'Virosis'            => $Virosis,
                'Goma Externa'       => $GomaExterna,
                'Inking'             => $Inking,
                'Otros Calidad'      => $OtrosCalidad,
                'Chanchito Blanco'       => $ChanchitoBlanco,
                'Daño por Polillas'      => $DanoPolilla,
                'Deshidratación'         => $Deshidratacion,
                'Escamas'                => $Escamas,
                'Heridas Abiertas'       => $HeridasAbiertas,
                'Heridas Cicatrizadas'   => $HeridasCicatrizadas,
                'Machucones'             => $Machucones,
                'Pudrición'              => $Pudricion,
                'Residuos'               => $Residuos,
                'Fruta Blanda'           => $FrutaBlanda,
                'Desgarro Peduncular'    => $DesgarroPeduncular,
                'Quemadura de Sol'       => $QuemaduraSol,
                'Carozo Partido'         => $CarozoPartido,
                'Grieta de Crecimiento'  => $GrietaCrecimiento,
                'Dano por Trips'         => $DanoTrips,
                'Hombros Blandos'        => $HombrosBlandos,
                'Punta Blanda'           => $PuntaBlanda,
                'Sutura Abierta'         => $SuturaAbierta,
                'Otros Condicion'        => $OtrosCondicion,
                 ]
             );



             $DefectsAll = $DefectsChunk->sortDesc()->all();














        $pdf = PDF::loadView('PreSif.Carozos.InformePDF',
        compact(
        'fecha',
        'muestras',
        'recepciones',
        'graficaCalibres',
        'calibresResult',
        'calibresCount',
        'DefectsAll',
        ));

        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('defaultFont', 'sans-serif');
        $pdf->setPaper('LETTER', 'landscape');


        return $pdf->stream("Informe de Recepciones ".$recepciones->especie.".Pdf");




    }







}
