<?php

namespace App\Http\Controllers\PreSif;

use App\Http\Controllers\Controller;
use App\Models\Dagen\Recepciones\DagenRecepcion;
use App\Models\Dagen\Recepciones\DagenRecepcionCalibre;
use App\Models\Dagen\Recepciones\DagenRecepcionMuestra;
use App\Models\Data\Inspector;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;




class PreSifDagenController extends Controller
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
        $especies            = Especie::find(5);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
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


        $recepciones   = DagenRecepcionMuestra::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('numero', 1)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Exportadoras($RequestExportadoras)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(15);





       return view('PreSif.Dagen.Index')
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
        $muestras      = DagenRecepcionMuestra::find($id);
        $recepciones   = DagenRecepcion::find($muestras->recepcion_id);





        //************************CALIBRES POR DETALLE********************************************* */
        $calibresMuestra         = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestras->numero)->where('porcentaje', '>', 0)->get();
        $calibresCount           = DagenRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestras->numero)->count();


         //DATOS CALIBRES PARA GRAFICA
         $labelsCalibres   = $calibresMuestra->pluck('calibre')->toArray(); // Nombres
         $dataCalibres     = $calibresMuestra->pluck('porcentaje')->toArray();       // Cantidad


         $chartDataCalibres = json_encode([
             'type' => 'bar',
             'data' => [
                 'labels' => $labelsCalibres,
                 'datasets' => [
                     [
                         'label' => 'Calibres',
                         'data' => $dataCalibres,
                         'backgroundColor' => 'rgba(65, 127, 135)',
                         'borderWidth' => 1,
                     ]
                 ],
             ],
         ]);

         // URL de QuickChart para generar el gráfico
         $graficaCalibres = 'https://quickchart.io/chart?c='.urlencode($chartDataCalibres);




           //Muestras Calidad
        $FondoVerde                    = $muestras->fondo_verde_porcent;
        $CuerudoSevero                 = $muestras->cuerudo_severo_porcent;
        $FaltaCubrimiento              = $muestras->falta_cubrimiento_porcent;
        $Deformes                      = $muestras->deformes_porcent;
        $FrutosDobles                  = $muestras->dobles_porcent;
        $Manchas                       = $muestras->manchas_porcent;
        $Roce                          = $muestras->roce_porcent;
        $GolpeSol                      = $muestras->golpe_sol_porcent;
        $Russet                        = $muestras->russet_porcent;
        $PreCalibre                    = $muestras->pre_calibre_porcent;
        $GomaExterna                   = $muestras->goma_externa_porcent;
        $OtrosCalidad                  = $muestras->otros_calidad_porcent;
        $SumCalidad                    = $muestras->sum_calidad_porcent;




       //Muestras Condición
       $AusenciaPedunculo              = $muestras->ausencia_pedunculo_porcent;
       $ChanchitoBlanco                = $muestras->chanchito_blanco_porcent;
       $DanoPolilla                    = $muestras->dano_polilla_porcent;
       $Deshidratacion                 = $muestras->deshidratacion_porcent;
       $DesgarroPeduncular             = $muestras->desgarro_peduncular_porcent;
       $EscamaSanJose                  = $muestras->escama_san_jose_porcent;
       $Sobremadurez                   = $muestras->sobremadurez_porcent;
       $FrutaBlanda                    = $muestras->fruta_blanda_porcent;
       $Partiduras                     = $muestras->partidura_porcent;
       $SuturaAbierta                  = $muestras->sutura_abierta_porcent;
       $HeridasAbiertas                = $muestras->herida_abierta_porcent;
       $HeridasCicatrizadas            = $muestras->herida_cicatrizada_porcent;
       $Machucones                     = $muestras->machucon_porcent;
       $Pudriciones                    = $muestras->pudricion_porcent;
       $Residuos                       = $muestras->residuo_porcent;
       $HombrosBlandos                 = $muestras->hombros_blandos_porcent;
       $QuemadoSol                     = $muestras->quemado_sol_porcent;
       $OtrosCondicion                 = $muestras->otros_condicion_porcent;
       $SumCondicion                   = $muestras->sum_condicion_porcent;







             $DefectsChunk = collect(
             [
                //Calidad
                'Ausencia de Pedúnculo'    => $AusenciaPedunculo,
                'Chanchito Blanco'         => $ChanchitoBlanco,
                'Daño de Polilla'          => $DanoPolilla,
                'Deshidratación'           => $Deshidratacion,
                'Desgarro Peduncular'      => $DesgarroPeduncular,
                'Escama San Jose'          => $EscamaSanJose,
                'Sobremadurez'             => $Sobremadurez,
                'Fruta Blanda'             => $FrutaBlanda,
                'Partiduras'               => $Partiduras,
                'Sutura Abierta'           => $SuturaAbierta,
                'Heridas Abiertas'         => $HeridasAbiertas,
                'Heridas Cicatrizadas'     => $HeridasCicatrizadas,
                'Machucones'               => $Machucones,
                'Pudriciones'              => $Pudriciones,
                'Residuos'                 => $Residuos,
                'Hombros Blandos'          => $HombrosBlandos,
                'Quemado de Sol'           => $QuemadoSol,
                'Otros Condicion'          => $OtrosCondicion,
                'Fondo Verde'              => $FondoVerde,
                'Cuerudo Severo'           => $CuerudoSevero,
                'Falta de Cubrimiento'     => $FaltaCubrimiento,
                'Deformes'                 => $Deformes,
                'Frutos Dobles'            => $FrutosDobles,
                'Manchas'                  => $Manchas,
                'Roce'                     => $Roce,
                'Golpe de Sol'             => $GolpeSol,
                'Russet'                   => $Russet,
                'Pre Calibre'              => $PreCalibre,
                'Goma Externa'             => $GomaExterna,
                'Otros Calidad'            => $OtrosCalidad,
                 ]
             );



             $DefectsAll = $DefectsChunk->sortDesc()->all();







        $pdf = PDF::loadView('PreSif.Dagen.InformePDF',
        compact(
        'fecha',
        'muestras',
        'recepciones',
        'graficaCalibres',
        'calibresCount',
        'calibresMuestra',
        'DefectsAll',
        ));

        $pdf->set_option('isRemoteEnabled', true);
        $pdf->set_option('defaultFont', 'sans-serif');
        $pdf->setPaper('LETTER', 'landscape');


        return $pdf->stream("Informe de Recepciones ".$recepciones->especie.".Pdf");




    }




}
