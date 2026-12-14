<?php

namespace App\Http\Controllers\Manzana\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibre;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Manzana\Recepciones\ManzanaRecepcion;
use App\Models\Manzana\Recepciones\ManzanaRecepcionBrix;
use App\Models\Manzana\Recepciones\ManzanaRecepcionCalibre;
use App\Models\Manzana\Recepciones\ManzanaRecepcionFirmeza;
use App\Models\Manzana\Recepciones\ManzanaRecepcionImagen;
use App\Models\Manzana\Recepciones\ManzanaRecepcionMuestra;
use App\Models\Manzana\Recepciones\ManzanaRecepcionTemperatura;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ManzanaRecepcionController extends Controller
{





    public function __construct()
    {
        $this->middleware('auth');
    }





    //INDEX RECEPCIONES AGUA SANTA
    public function IndexMonfrut(Request $request)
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


        $exportadoras        = Exportadora::find(1);
        $productores         = Productor::where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();
        $especies            = Especie::find(6);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount        = Planta::count();



        //Request
        $RequestProductores            = $request->productor_id;
        $RequestCampos                 = $request->campo_id;
        $RequestVariedades             = $request->variedad_id;
        $RequestExportadoras           = $request->exportadora_id;
        $RequestLotes                  = $request->lote;
        $RequestGuias                  = $request->guia;


        $recepciones   = ManzanaRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadoras->id)
            ->Productores($RequestProductores)
            ->Campos($RequestCampos)
            ->Variedad($RequestVariedades)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(10);



        return view('Manzana.Recepciones.Monfrut')
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('especies', $especies)
            ->with('recepciones', $recepciones)
            ->with('inspectores', $inspectores)
            ->with('variedades', $variedades)
            ->with('csgList', $csgList)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount);


    }





    //INDEX RECEPCIONES CLIENTES
    public function IndexClientes(Request $request)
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


        $exportadoras        = Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();
        $productores         = Productor::orderBy('razon_social')->where('estado', 'Activo')->get();
        $especies            = Especie::find(6);
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();



         //Request
         $RequestProductores            = $request->productor_id;
         $RequestCampos                 = $request->campo_id;
         $RequestVariedades             = $request->variedad_id;
         $RequestExportadoras           = $request->exportadora_id;
         $RequestLotes                  = $request->lote;
         $RequestGuias                  = $request->guia;


         $recepciones   = ManzanaRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
                ->where('exportadora_id', '!=', 1)
                ->Productores($RequestProductores)
                ->Campos($RequestCampos)
                ->Variedad($RequestVariedades)
                ->Exportadoras($RequestExportadoras)
                ->Lotes($RequestLotes)
                ->Guias($RequestGuias)
                ->orderBy('id', 'Desc')
                ->paginate(10);



        return view('Manzana.Recepciones.Clientes')
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('especies', $especies)
            ->with('recepciones', $recepciones)
            ->with('inspectores', $inspectores)
            ->with('variedades', $variedades);


    }
















    //SAVE
    public function Save(Request $request)
    {
         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;



         //Find
         $exportadoras       = Exportadora::find($request->exportadora_id);
         $productores        = Productor::find($request->productor_id);
         $campos             = ProductorCampo::find($request->campo_id);
         $especies           = Especie::find($request->especie_id);
         $variedades         = Variedad::find($request->variedad_id);



        //Códigos
        $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedades->nombre)->substr(0, 1);


        if($request->lote != ""){
            $recepcionExist       = ManzanaRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->count();
        } else {
            $recepcionExist       = 0;
        }



        if($recepcionExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $recepciones = new ManzanaRecepcion();
            $recepciones->temporada                  = $temporada->temporada;
            $recepciones->exportadora_id             = $exportadoras->id;
            $recepciones->exportadora                = $exportadoras->nombre;
            $recepciones->productor_id               = $productores->id;
            $recepciones->productor                  = $productores->razon_social;
            $recepciones->campo_id                   = $campos->id;
            $recepciones->campo                      = $campos->nombre;
            $recepciones->csg                        = $campos->csg;
            $recepciones->especie_id                 = $especies->id;
            $recepciones->especie                    = $especies->nombre;
            $recepciones->variedad_id                = $variedades->id;
            $recepciones->variedad                   = $variedades->nombre;
            $recepciones->fecha_cosecha              = $request->fecha_cosecha;
            $recepciones->fecha_recepcion            = $request->fecha_recepcion;
            $recepciones->fecha_inspeccion           = $request->fecha_inspeccion;
            $recepciones->lote                       = $request->lote;
            $recepciones->guia                       = $request->guia;
            $recepciones->bins                       = $request->bins;
            $recepciones->sdp                        = $request->sdp;
            $recepciones->hora                       = $request->hora;
            $recepciones->planta                     = $request->planta;
            $recepciones->estado_email               = '';
            $recepciones->estado                     = 'Activo';
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->prefrio                    = $request->prefrio;
            $recepciones->save();


            $recepcionFind = ManzanaRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->url                        = Str::uuid().'-'.$recepcionFind->id;
            $recepcionFind->save();



             //Guardar Muestra
             $LastNum      = ManzanaRecepcionMuestra::where('temporada', $temporada->temporada)->where('recepcion_id', $recepciones->id)->latest()->first();


            if($LastNum == ""){
                $Numero    = 0+1;
                $tipo      = 'MUESTRA';

            }

            else{
                $Numero    = $LastNum->numero+1;
                $tipo      = 'CONTRAMUESTRA';

            }

            $muestras = new ManzanaRecepcionMuestra();
            $muestras->temporada                 = $recepcionFind->temporada;
            $muestras->codigo                    = $recepcionFind->codigo;
            $muestras->exportadora_id            = $recepcionFind->exportadora_id;
            $muestras->exportadora               = $recepcionFind->exportadora;
            $muestras->productor_id              = $recepcionFind->productor_id;
            $muestras->productor                 = $recepcionFind->productor;
            $muestras->campo_id                  = $recepcionFind->campo_id;
            $muestras->campo                     = $recepcionFind->campo;
            $muestras->csg                       = $recepcionFind->csg;
            $muestras->especie_id                = $recepcionFind->especie_id;
            $muestras->especie                   = $recepcionFind->especie;
            $muestras->variedad_id               = $recepcionFind->variedad_id;
            $muestras->variedad                  = $recepcionFind->variedad;
            $muestras->fecha_recepcion           = $recepcionFind->fecha_recepcion;
            $muestras->planta                    = $recepcionFind->planta;
            $muestras->lote                      = $recepcionFind->lote;
            $muestras->guia                      = $recepcionFind->guia;
            $muestras->agregar_categoria         = 'SI';
            $muestras->numero                    = $Numero;
            $muestras->tipo                      = $tipo;
            $muestras->recepcion_id              = $recepcionFind->id;
            $muestras->save();

            return redirect(url('Manzana/Recepciones/Muestra', ['id' => $recepcionFind->id, 'muestra' => $Numero ]))
                 ->with('Guardar-registro', 'ok');


        }






    }






    //ELIMINAR RECEPCION
    public function Delete($id)
    {

        $imagenes =  ManzanaRecepcionImagen::where('recepcion_id', $id)->get();

        foreach ($imagenes as $delete) {

            $imagenesDelete = ManzanaRecepcionImagen::where('id', $delete->id)->first();
             if(Storage::delete($imagenesDelete->imagen)){
                $imagenesDelete->delete();
            }

         }

         $recepciones  = ManzanaRecepcion::find($id);
         $recepciones->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }







    //****************************************INFORMACIÓN GENERAL************************************************ */
     //INFORMACION INFORME
     public function Info($id)
     {

        $recepciones         = ManzanaRecepcion::find($id);
        $muestras            = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();

        $exportadoras        = Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();
        $productores         = Productor::where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('familia', 'MANZANAS')->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('familia', 'MANZANAS')->where('estado', 'Activo')->get();



         return view('Manzana.Recepciones.Informacion')
             ->with('recepciones', $recepciones)
             ->with('muestras', $muestras)
             ->with('especies', $especies)
             ->with('variedades', $variedades)
             ->with('inspectores', $inspectores)
             ->with('productores', $productores)
             ->with('exportadoras', $exportadoras);
     }









     //UPDATE INFO
     public function InfoUpdate(Request $request, $id)
     {


         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;



        //Find
        $recepciones        = ManzanaRecepcion::find($id);
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productores        = Productor::find($request->productor_id);
        $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);



        //Códigos
        $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedades->nombre)->substr(0, 1);


        if($request->lote != ""){
            $recepcionExist       = ManzanaRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->where('id', '!=', $recepciones->id)->count();
        } else {
            $recepcionExist       = 0;
        }



        if($recepcionExist > 0){

            return back()
                ->with('Validacion', 'ok');


        } else {

            $recepciones->exportadora_id             = $exportadoras->id;
            $recepciones->exportadora                = $exportadoras->nombre;
            $recepciones->productor_id               = $productores->id;
            $recepciones->productor                  = $productores->razon_social;
            $recepciones->campo_id                   = $campos->id;
            $recepciones->campo                      = $campos->nombre;
            $recepciones->csg                        = $campos->csg;
            $recepciones->especie_id                 = $especies->id;
            $recepciones->especie                    = $especies->nombre;
            $recepciones->variedad_id                = $variedades->id;
            $recepciones->variedad                   = $variedades->nombre;
            $recepciones->fecha_cosecha              = $request->fecha_cosecha;
            $recepciones->fecha_recepcion            = $request->fecha_recepcion;
            $recepciones->fecha_inspeccion           = $request->fecha_inspeccion;
            $recepciones->lote                       = $request->lote;
            $recepciones->guia                       = $request->guia;
            $recepciones->bins                       = $request->bins;
            $recepciones->sdp                        = $request->sdp;
            $recepciones->hora                       = $request->hora;
            $recepciones->planta                     = $request->planta;
            $recepciones->estado                     = $request->estado;
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->prefrio                    = $request->prefrio;
            $recepciones->save();

            $recepcionFind = ManzanaRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->save();



            //Muestra
            ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)
            ->update([
                "codigo"                    => $recepcionFind->codigo,
                "exportadora_id"            => $recepciones->exportadora_id,
                "exportadora"               => $recepciones->exportadora,
                "productor_id"              => $recepciones->productor_id,
                "productor"                 => $recepciones->productor,
                "campo_id"                  => $recepciones->campo_id,
                "campo"                     => $recepciones->campo,
                "csg"                       => $recepciones->csg,
                "especie_id"                => $recepciones->especie_id,
                "especie"                   => $recepciones->especie,
                "variedad_id"               => $recepciones->variedad_id,
                "variedad"                  => $recepciones->variedad,
                "fecha_recepcion"           => $recepciones->fecha_recepcion,
                "planta"                    => $recepciones->planta,
                "lote"                      => $recepciones->lote,
                "guia"                      => $recepciones->guia,
            ]);


        //Calibre
        ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)
        ->update([
            "codigo"                    => $recepcionFind->codigo,
            "exportadora_id"            => $recepciones->exportadora_id,
            "exportadora"               => $recepciones->exportadora,
            "productor_id"              => $recepciones->productor_id,
            "productor"                 => $recepciones->productor,
            "campo_id"                  => $recepciones->campo_id,
            "campo"                     => $recepciones->campo,
            "csg"                       => $recepciones->csg,
            "especie_id"                => $recepciones->especie_id,
            "especie"                   => $recepciones->especie,
            "variedad_id"               => $recepciones->variedad_id,
            "variedad"                  => $recepciones->variedad,
            "fecha_recepcion"           => $recepciones->fecha_recepcion,
            "planta"                    => $recepciones->planta,
            "lote"                      => $recepciones->lote,
            "guia"                      => $recepciones->guia,
        ]);


        //Imagen
        ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)
        ->update([
            "codigo"                    => $recepcionFind->codigo,
            "exportadora_id"            => $recepciones->exportadora_id,
            "exportadora"               => $recepciones->exportadora,
            "productor_id"              => $recepciones->productor_id,
            "productor"                 => $recepciones->productor,
            "campo_id"                  => $recepciones->campo_id,
            "campo"                     => $recepciones->campo,
            "csg"                       => $recepciones->csg,
            "especie_id"                => $recepciones->especie_id,
            "especie"                   => $recepciones->especie,
            "variedad_id"               => $recepciones->variedad_id,
            "variedad"                  => $recepciones->variedad,
            "fecha_recepcion"           => $recepciones->fecha_recepcion,
            "planta"                    => $recepciones->planta,
            "lote"                      => $recepciones->lote,
            "guia"                      => $recepciones->guia,
        ]);


            return back()
                ->with('Update-registro', 'ok');


        }





     }













    //****************************************MUESTRAS************************************************ */
    //MUESTRA
    public function Samples($id, $muestra)
    {


        $recepciones     = ManzanaRecepcion::find($id);
        $muestraFisrt    = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras        = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes        = ManzanaRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenCount     = ManzanaRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();


        //Calibres
        $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->count();
        if($CalibresVariedad > 0){
            $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->get();
        } else {
            $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('estado', 'Activo')->get();
        }



        //Calibres
        $calibresCount         = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '!=', null)->count();
        $calibresSinPeso       = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '=', null)->count();
        $calibresCountSP       = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->count();



        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = ManzanaRecepcionCalibre::groupBy('calibre', 'numero_orden')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestra)
            ->where('calibre', '!=', null)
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






        //Calibres
        $avgCalibres                = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('peso_fruto');
        $CalibresList               = ManzanaRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->select('peso_fruto')->get();
        $countCalibres              = collect($CalibresList)->count();

        if($countCalibres > 0){

            $maxCalibreCollect           = collect($CalibresList)->max();
            $minCalibreCollect           = collect($CalibresList)->min();
            $maxCalibres                 = $maxCalibreCollect->peso_fruto;
            $minCalibres                 = $minCalibreCollect->peso_fruto;

        } else{

            $maxCalibres                 = null;
            $minCalibres                 = null;

        }




        //Muestras Brix
        $brixSampleCount     = ManzanaRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $muestrasBrix        = ManzanaRecepcionBrix::groupBy('recepcion_id')
                ->where('recepcion_id', $recepciones->id)
                ->where('numero', $muestraFisrt->numero)
                ->select(['recepcion_id'])
                ->get();



        //Muestras Firmezas
        // $FirmezasSampleCount     = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        // $muestrasFirmezas        = CerezasRecepcionFirmeza::groupBy('color', 'recepcion_id')
        //         ->where('recepcion_id', $recepciones->id)
        //         ->where('numero', $muestraFisrt->numero)
        //         ->select(['color', 'recepcion_id'])
        //         ->get();





         //Muestras Temperaturas
         $TemperaturasSampleCount     = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
         $TemperaturasIncompletos     = ManzanaRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
         $muestrasTemperaturas        = ManzanaRecepcionTemperatura::groupBy('recepcion_id')
             ->where('temperatura', '>', 0)
             ->where('recepcion_id', $recepciones->id)
             ->where('numero', $muestraFisrt->numero)
             ->select([
                 DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                 DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                 DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                 'recepcion_id'
             ])
             ->get();




        //FIRMEZAS
        $firmezasCount   = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $AvgPsiMin_1     = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('firmeza_min');
        $AvgPsiMax_2     = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('firmeza_max');
        $AvgBrix         = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('brix');
        $AvgAlmidon      = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->avg('almidon');

        $firmezasSinDatos = ManzanaRecepcionFirmeza::where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->where('numero', $muestraFisrt->numero)
            ->where('almidon', NULL)
            ->count();





        return view('Manzana.Recepciones.Muestra', $dataCalibres)
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('brixSampleCount', $brixSampleCount)
            ->with('muestrasBrix', $muestrasBrix)
            ->with('TemperaturasSampleCount', $TemperaturasSampleCount)
            ->with('TemperaturasIncompletos', $TemperaturasIncompletos)
            ->with('muestrasTemperaturas', $muestrasTemperaturas)
            ->with('calibresCount', $calibresCount)
            ->with('avgCalibres', $avgCalibres)
            ->with('maxCalibres', $maxCalibres)
            ->with('minCalibres', $minCalibres)
            ->with('calibresCountSP', $calibresCountSP)
            ->with('calibresSinPeso', $calibresSinPeso)
            ->with('calibresResult', $calibresResult)
            ->with('firmezasCount', $firmezasCount)
            ->with('AvgPsiMin_1', $AvgPsiMin_1)
            ->with('AvgPsiMax_2', $AvgPsiMax_2)
            ->with('AvgBrix', $AvgBrix)
            ->with('AvgAlmidon', $AvgAlmidon)
            ->with('firmezasSinDatos', $firmezasSinDatos);

    }







     //UPDATE MUESTRAS
     public function SamplesUpdate(Request $request, $id)
     {
         $recepciones          = ManzanaRecepcion::find($id);
         $muestras             = ManzanaRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();



         $muestras->frutos_muestra                               = $request->frutos_muestra;

         //Caliddad
         $muestras->coloracion_blanca                                = $request->coloracion_blanca;
         $muestras->coloracion_blanca_porcent                        = $request->coloracion_blanca_porcent;
         $muestras->coloracion_rojiza                                = $request->coloracion_rojiza;
         $muestras->coloracion_rojiza_porcent                        = $request->coloracion_rojiza_porcent;
         $muestras->corcho                                           = $request->corcho;
         $muestras->corcho_porcent                                   = $request->corcho_porcent;
         $muestras->dano_granizo                                     = $request->dano_granizo;
         $muestras->dano_granizo_porcent                             = $request->dano_granizo_porcent;
         $muestras->dano_helada                                      = $request->dano_helada;
         $muestras->dano_helada_porcent                              = $request->dano_helada_porcent;
         $muestras->falta_color                                      = $request->falta_color;
         $muestras->falta_color_porcent                              = $request->falta_color_porcent;
         $muestras->deformes                                         = $request->deformes;
         $muestras->deformes_porcent                                 = $request->deformes_porcent;
         $muestras->golpe_sol                                        = $request->golpe_sol;
         $muestras->golpe_sol_porcent                                = $request->golpe_sol_porcent;
         $muestras->golpe_sol_severo                                 = $request->golpe_sol_severo;
         $muestras->golpe_sol_severo_porcent                         = $request->golpe_sol_severo_porcent;
         $muestras->infiltracion                                     = $request->infiltracion;
         $muestras->infiltracion_porcent                             = $request->infiltracion_porcent;
         $muestras->manchas                                          = $request->manchas;
         $muestras->manchas_porcent                                  = $request->manchas_porcent;
         $muestras->precalibre                                       = $request->precalibre;
         $muestras->precalibre_porcent                               = $request->precalibre_porcent;
         $muestras->ramaleo                                          = $request->ramaleo;
         $muestras->ramaleo_porcent                                  = $request->ramaleo_porcent;
         $muestras->roce                                             = $request->roce;
         $muestras->roce_porcent                                     = $request->roce_porcent;
         $muestras->russet_peduncular                                = $request->russet_peduncular;
         $muestras->russet_peduncular_porcent                        = $request->russet_peduncular_porcent;
         $muestras->russet_superficial                               = $request->russet_superficial;
         $muestras->russet_superficial_porcent                       = $request->russet_superficial_porcent;
         $muestras->venturia                                         = $request->venturia;
         $muestras->venturia_porcent                                 = $request->venturia_porcent;
         $muestras->otros_calidad                                    = $request->otros_calidad;
         $muestras->otros_calidad_porcent                            = $request->otros_calidad_porcent;
         $muestras->sum_calidad                                      = $request->sum_calidad;
         $muestras->nota_calidad                                     = $request->nota_calidad;

         //Condición
         $muestras->bitter_pit                                       = $request->bitter_pit;
         $muestras->bitter_pit_porcent                               = $request->bitter_pit_porcent;
         $muestras->chanchito_blanco                                 = $request->chanchito_blanco;
         $muestras->chanchito_blanco_porcent                         = $request->chanchito_blanco_porcent;
         $muestras->corazon_acuoso                                   = $request->corazon_acuoso;
         $muestras->corazon_acuoso_porcent                           = $request->corazon_acuoso_porcent;
         $muestras->corazon_mohoso                                   = $request->corazon_mohoso;
         $muestras->corazon_mohoso_porcent                           = $request->corazon_mohoso_porcent;
         $muestras->dano_polilla                                     = $request->dano_polilla;
         $muestras->dano_polilla_porcent                             = $request->dano_polilla_porcent;
         $muestras->desgarro_peduncular                              = $request->desgarro_peduncular;
         $muestras->desgarro_peduncular_porcent                      = $request->desgarro_peduncular_porcent;
         $muestras->deshidratacion_fruto                             = $request->deshidratacion_fruto;
         $muestras->deshidratacion_fruto_porcent                     = $request->deshidratacion_fruto_porcent;
         $muestras->escaldado_superficial                            = $request->escaldado_superficial;
         $muestras->escaldado_superficial_porcent                    = $request->escaldado_superficial_porcent;
         $muestras->escama_san_jose                                  = $request->escama_san_jose;
         $muestras->escama_san_jose_porcent                          = $request->escama_san_jose_porcent;
         $muestras->grietas_checking                                 = $request->grietas_checking;
         $muestras->grietas_checking_porcent                         = $request->grietas_checking_porcent;
         $muestras->grietas_cracking                                 = $request->grietas_cracking;
         $muestras->grietas_cracking_porcent                         = $request->grietas_cracking_porcent;
         $muestras->grietas_flecking                                 = $request->grietas_flecking;
         $muestras->grietas_flecking_porcent                         = $request->grietas_flecking_porcent;
         $muestras->herida_peduncular                                = $request->herida_peduncular;
         $muestras->herida_peduncular_porcent                        = $request->herida_peduncular_porcent;
         $muestras->herida_abierta                                   = $request->herida_abierta;
         $muestras->herida_abierta_porcent                           = $request->herida_abierta_porcent;
         $muestras->herida_cicatrizada                               = $request->herida_cicatrizada;
         $muestras->herida_cicatrizada_porcent                       = $request->herida_cicatrizada_porcent;
         $muestras->machucon                                         = $request->machucon;
         $muestras->machucon_porcent                                 = $request->machucon_porcent;
         $muestras->lenticelosis                                     = $request->lenticelosis;
         $muestras->lenticelosis_porcent                             = $request->lenticelosis_porcent;
         $muestras->pardeamiento_interno                             = $request->pardeamiento_interno;
         $muestras->pardeamiento_interno_porcent                     = $request->pardeamiento_interno_porcent;
         $muestras->partidura_peduncular                             = $request->partidura_peduncular;
         $muestras->partidura_peduncular_porcent                     = $request->partidura_peduncular_porcent;
         $muestras->pudriciones                                      = $request->pudriciones;
         $muestras->pudriciones_porcent                              = $request->pudriciones_porcent;
         $muestras->pulgon_lanigero                                  = $request->pulgon_lanigero;
         $muestras->pulgon_lanigero_porcent                          = $request->pulgon_lanigero_porcent;
         $muestras->quemadura_sol                                    = $request->quemadura_sol;
         $muestras->quemadura_sol_porcent                            = $request->quemadura_sol_porcent;
         $muestras->residuos_quimicos                                = $request->residuos_quimicos;
         $muestras->residuos_quimicos_porcent                        = $request->residuos_quimicos_porcent;
         $muestras->sobremadurez                                     = $request->sobremadurez;
         $muestras->sobremadurez_porcent                             = $request->sobremadurez_porcent;
         $muestras->dano_tijera                                      = $request->dano_tijera;
         $muestras->dano_tijera_porcent                              = $request->dano_tijera_porcent;
         $muestras->partidura_calicinal                              = $request->partidura_calicinal;
         $muestras->partidura_calicinal_porcent                      = $request->partidura_calicinal_porcent;
         $muestras->otros_condicion                                  = $request->otros_condicion;
         $muestras->otros_condicion_porcent                          = $request->otros_condicion_porcent;
         $muestras->sum_condicion                                    = $request->sum_condicion;
         $muestras->nota_condicion                                   = $request->nota_condicion;

         //Categorías
         $muestras->choice                                           = $request->choice;
         $muestras->choice_porcent                                   = $request->choice_porcent;
         $muestras->fancy                                            = $request->fancy;
         $muestras->fancy_porcent                                    = $request->fancy_porcent;
         $muestras->extra_fancy                                      = $request->extra_fancy;
         $muestras->extra_fancy_porcent                              = $request->extra_fancy_porcent;
         $muestras->premium                                          = $request->premium;
         $muestras->premium_porcent                                  = $request->premium_porcent;
         $muestras->cripps_pink                                      = $request->cripps_pink;
         $muestras->cripps_pink_porcent                              = $request->cripps_pink_porcent;
         $muestras->pink_lady                                        = $request->pink_lady;
         $muestras->pink_lady_porcent                                = $request->pink_lady_porcent;
         $muestras->totales_categoria                                = $request->totales_categoria;
         $muestras->totales_categoria_porcent                        = $request->totales_categoria_porcent;
         $muestras->agregar_categoria                                = $request->agregar_categoria;


         $muestras->observaciones                                    = $request->observaciones;
         $muestras->exportable                                       = $request->exportable;
         $muestras->comercial                                        = $request->comercial;
         $muestras->recepcion_id                                     = $recepciones->id;
         $muestras->save();




         //NOTA REPORTE
        //NOTA A
        if($muestras->coloracion_blanca_porcent >= 0 && $muestras->coloracion_blanca_porcent  <= 15.0){
            $notaCalidad    = 'A';
            $causaCalidad   = 'COLORACION BLANCA';
        } else if($muestras->coloracion_rojiza_porcent >= 0 && $muestras->coloracion_rojiza_porcent  <= 15.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'COLORACION ROJIZA';
        } else if($muestras->corcho_porcent >= 0 && $muestras->corcho_porcent  <= 10.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'CORCHO';
        } else if($muestras->dano_granizo_porcent >= 0 && $muestras->dano_granizo_porcent  <= 10.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'DAÑO GRANIZO';
        } else if($muestras->dano_helada_porcent >= 0 && $muestras->dano_helada_porcent  <= 15.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'DAÑO HELADA';
        } else if($muestras->falta_color_porcent >= 0 && $muestras->falta_color_porcent  <= 15.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'FALTA DE COLOR';
        } else if($muestras->deformes_porcent >= 0 && $muestras->deformes_porcent  <= 20.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'DEFORMES';
        } else if($muestras->golpe_sol_porcent >= 0 && $muestras->golpe_sol_porcent  <= 10.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'GOLPE DE SOL';
        } else if($muestras->golpe_sol_severo_porcent >= 0 && $muestras->golpe_sol_severo_porcent  <= 10.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'GOLPE DE SOL SEVERO';
        } else if($muestras->infiltracion_porcent >= 0 && $muestras->infiltracion_porcent  <= 10.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'INFILTRACION';
        } else if($muestras->manchas_porcent >= 0 && $muestras->manchas_porcent  <= 15.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'MANCHAS';
        } else if($muestras->precalibre_porcent >= 0 && $muestras->precalibre_porcent  <= 10.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'PRECALIBRE';
        } else if($muestras->ramaleo_porcent >= 0 && $muestras->ramaleo_porcent  <= 10.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'RAMALEO';
        } else if($muestras->roce_porcent >= 0 && $muestras->roce_porcent  <= 10.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'ROCE';
        } else if($muestras->russet_peduncular_porcent >= 0 && $muestras->russet_peduncular_porcent  <= 15.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'RUSSET PEDUN.';
        } else if($muestras->russet_superficial_porcent >= 0 && $muestras->russet_superficial_porcent  <= 15.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'RUSSET';
        } else if($muestras->venturia_porcent >= 0 && $muestras->venturia_porcent  <= 15.0){
            $notaCalidad     = 'A';
             $causaCalidad   = 'VENTURIA';
        }



         //NOTA B
         if($muestras->coloracion_blanca_porcent >= 15.0001 && $muestras->coloracion_blanca_porcent  <= 25.0){
            $notaCalidad    = 'B';
            $causaCalidad   = 'COLORACION BLANCA';
        } else if($muestras->coloracion_rojiza_porcent >= 15.0001 && $muestras->coloracion_rojiza_porcent  <= 25.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'COLORACION ROJIZA';
        } else if($muestras->corcho_porcent >= 10.0001 && $muestras->corcho_porcent  <= 15.0){
            $notaCalidad     = 'B';
            $causaCalidad   = 'CORCHO';
        } else if($muestras->dano_granizo_porcent >= 10.0001 && $muestras->dano_granizo_porcent  <= 15.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'DAÑO GRANIZO';
        } else if($muestras->dano_helada_porcent >= 15.0001 && $muestras->dano_helada_porcent  <= 25.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'DAÑO HELADA';
        } else if($muestras->falta_color_porcent >= 15.0001 && $muestras->falta_color_porcent  <= 25.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'FALTA DE COLOR';
        } else if($muestras->deformes_porcent >= 20.0001 && $muestras->deformes_porcent  <= 25.0){
            $notaCalidad     = 'B';
            $causaCalidad   = 'DEFORMES';
        } else if($muestras->golpe_sol_porcent >= 10.0001 && $muestras->golpe_sol_porcent  <= 15.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'GOLPE DE SOL';
        } else if($muestras->golpe_sol_severo_porcent >= 10.0001 && $muestras->golpe_sol_severo_porcent  <= 15.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'GOLPE DE SOL SEVERO';
        } else if($muestras->infiltracion_porcent >= 10.0001 && $muestras->infiltracion_porcent  <= 15.0){
            $notaCalidad     = 'B';
            $causaCalidad   = 'INFILTRACION';
        } else if($muestras->manchas_porcent >= 15.0001 && $muestras->manchas_porcent  <= 25.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'MANCHAS';
        } else if($muestras->precalibre_porcent >= 10.0001 && $muestras->precalibre_porcent  <= 15.0){
            $notaCalidad     = 'B';
            $causaCalidad   = 'PRECALIBRE';
        } else if($muestras->ramaleo_porcent >= 10.0001 && $muestras->ramaleo_porcent  <= 15.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'RAMALEO';
        } else if($muestras->roce_porcent >= 10.0001 && $muestras->roce_porcent  <= 15.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'ROCE';
        } else if($muestras->russet_peduncular_porcent >= 15.0001 && $muestras->russet_peduncular_porcent  <= 25.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'RUSSET PEDUN.';
        } else if($muestras->russet_superficial_porcent >= 15.0001 && $muestras->russet_superficial_porcent  <= 25.0){
            $notaCalidad     = 'B';
            $causaCalidad   = 'RUSSET';
        } else if($muestras->venturia_porcent >= 15.0001 && $muestras->venturia_porcent  <= 25.0){
            $notaCalidad     = 'B';
             $causaCalidad   = 'VENTURIA';
        }




        //NOTA C
        if($muestras->coloracion_blanca_porcent >= 25.0001){
            $notaCalidad    = 'C';
            $causaCalidad   = 'COLORACION BLANCA';
        } else if($muestras->coloracion_rojiza_porcent >= 25.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'COLORACION ROJIZA';
        } else if($muestras->corcho_porcent >= 15.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'CORCHO';
        } else if($muestras->dano_granizo_porcent >= 15.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'DAÑO GRANIZO';
        } else if($muestras->dano_helada_porcent >= 25.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'DAÑO HELADA';
        } else if($muestras->falta_color_porcent >= 25.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'FALTA DE COLOR';
        } else if($muestras->deformes_porcent >= 25.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'DEFORMES';
        } else if($muestras->golpe_sol_porcent >= 15.0001){
            $notaCalidad     = 'C';
             $causaCalidad   = 'GOLPE DE SOL';
        } else if($muestras->golpe_sol_severo_porcent >= 15.0001){
            $notaCalidad     = 'C';
             $causaCalidad   = 'GOLPE DE SOL SEVERO';
        } else if($muestras->infiltracion_porcent >= 15.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'INFILTRACION';
        } else if($muestras->manchas_porcent >= 25.0001){
            $notaCalidad     = 'C';
             $causaCalidad   = 'MANCHAS';
        } else if($muestras->precalibre_porcent >= 15.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'PRECALIBRE';
        } else if($muestras->ramaleo_porcent >= 15.0001){
            $notaCalidad     = 'C';
             $causaCalidad   = 'RAMALEO';
        } else if($muestras->roce_porcent >= 15.0001){
            $notaCalidad     = 'C';
             $causaCalidad   = 'ROCE';
        } else if($muestras->russet_peduncular_porcent >= 25.0001){
            $notaCalidad     = 'C';
             $causaCalidad   = 'RUSSET PEDUN.';
        } else if($muestras->russet_superficial_porcent >= 25.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'RUSSET';
        } else if($muestras->venturia_porcent >= 25.0001){
            $notaCalidad     = 'C';
            $causaCalidad   = 'VENTURIA';
        }






        //NOTA 1
        if($muestras->chanchito_blanco_porcent >= 0 && $muestras->chanchito_blanco_porcent  <= 1.0){
            $notaCondicion    = '1';
            $causacondicion   = 'CHANCHITO BLANCO';
        } else if($muestras->corazon_acuoso_porcent >= 0 && $muestras->corazon_acuoso_porcent  <= 5.0){
             $notaCondicion    = '1';
             $causacondicion   = 'CORAZON ACUOSO';
        } else if($muestras->corazon_mohoso_porcent >= 0 && $muestras->corazon_mohoso_porcent  <= 1.0){
             $notaCondicion    = '1';
             $causacondicion   = 'CORAZON MOHOSO';
        } else if($muestras->desgarro_peduncular_porcent >= 0 && $muestras->desgarro_peduncular_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'DESGARRO PEDUN.';
        } else if($muestras->deshidratacion_fruto_porcent >= 0 && $muestras->deshidratacion_fruto_porcent  <= 3.0){
             $notaCondicion    = '1';
             $causacondicion   = 'DESHIDRATACION';
        } else if($muestras->escaldado_superficial_porcent >= 0 && $muestras->escaldado_superficial_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'ESCALDADO SUPERFICIAL';
        } else if($muestras->escama_san_jose_porcent >= 0 && $muestras->escama_san_jose_porcent  <= 1.0){
             $notaCondicion    = '1';
             $causacondicion   = 'ESCAMA S. JOSE';
        } else if($muestras->grietas_checking_porcent >= 0 && $muestras->grietas_checking_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'GRIETAS CHECKING';
        } else if($muestras->grietas_cracking_porcent >= 0 && $muestras->grietas_cracking_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'GRIETAS CRACKING';
        } else if($muestras->grietas_flecking_porcent >= 0 && $muestras->grietas_flecking_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'GRIETAS FLECKING';
        } else if($muestras->herida_peduncular_porcent >= 0 && $muestras->herida_peduncular_porcent  <= 5.0){
             $notaCondicion    = '1';
             $causacondicion   = 'HERIDA PEDUNCULAR';
        } else if($muestras->herida_abierta_porcent >= 0 && $muestras->herida_abierta_porcent  <= 5.0){
             $notaCondicion    = '1';
             $causacondicion   = 'HERIDAS ABIERTAS';
        } else if($muestras->herida_cicatrizada_porcent >= 0 && $muestras->herida_cicatrizada_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'HERIDAS CICATRIZ.';
        } else if($muestras->machucon_porcent >= 0 && $muestras->machucon_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'MACHUCONES';
        } else if($muestras->lenticelosis_porcent >= 0 && $muestras->lenticelosis_porcent  <= 5.0){
             $notaCondicion    = '1';
             $causacondicion   = 'LENTICELOSIS';
        } else if($muestras->partidura_peduncular_porcent >= 0 && $muestras->partidura_peduncular_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'PARTIDURA PEDUNCULAR';
        } else if($muestras->pulgon_lanigero_porcent >= 0 && $muestras->pulgon_lanigero_porcent  <= 1.0){
             $notaCondicion    = '1';
             $causacondicion   = 'PULGON LANIGERO';
        } else if($muestras->quemadura_sol_porcent >= 0 && $muestras->quemadura_sol_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'QUEMADURA DE SOL';
        } else if($muestras->sobremadurez_porcent >= 0 && $muestras->sobremadurez_porcent  <= 10.0){
             $notaCondicion    = '1';
             $causacondicion   = 'SOBREMADUREZ';
        } else if($muestras->dano_tijera_porcent >= 0 && $muestras->dano_tijera_porcent  <= 5.0){
             $notaCondicion    = '1';
             $causacondicion   = 'DAÑO TIJERAS';
        }





         //NOTA 2
         if($muestras->bitter_pit_porcent > 0 && $muestras->bitter_pit_porcent  <= 3.0){
            $notaCondicion    = '2';
            $causacondicion   = 'BITTER PIT';
        } else if($muestras->chanchito_blanco_porcent >= 1.0001 && $muestras->chanchito_blanco_porcent  <= 3.0){
            $notaCondicion    = '2';
            $causacondicion   = 'CHANCHITO BLANCO';
        } else if($muestras->corazon_acuoso_porcent >= 5.0001 && $muestras->corazon_acuoso_porcent  <= 8.0){
            $notaCondicion    = '2';
            $causacondicion   = 'CORAZON ACUOSO';
        } else if($muestras->corazon_mohoso_porcent >= 1.0001 && $muestras->corazon_mohoso_porcent  <= 3.0){
            $notaCondicion    = '2';
             $causacondicion   = 'CORAZON MOHOSO';
        } else if($muestras->desgarro_peduncular_porcent >= 10.0001 && $muestras->desgarro_peduncular_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'DESGARRO PEDUN.';
        } else if($muestras->deshidratacion_fruto_porcent >= 3.0001 && $muestras->deshidratacion_fruto_porcent  <= 8.0){
            $notaCondicion    = '2';
             $causacondicion   = 'DESHIDRATACION';
        } else if($muestras->escaldado_superficial_porcent >= 10.0001 && $muestras->escaldado_superficial_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'ESCALDADO SUPERFICIAL';
        } else if($muestras->escama_san_jose_porcent >= 1.0001 && $muestras->escama_san_jose_porcent  <= 3.0){
            $notaCondicion    = '2';
             $causacondicion   = 'ESCAMA S. JOSE';
        } else if($muestras->grietas_checking_porcent >= 10.0001 && $muestras->grietas_checking_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'GRIETAS CHECKING';
        } else if($muestras->grietas_cracking_porcent >= 10.0001 && $muestras->grietas_cracking_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'GRIETAS CRACKING';
        } else if($muestras->grietas_flecking_porcent >= 10.0001 && $muestras->grietas_flecking_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'GRIETAS FLECKING';
        } else if($muestras->herida_peduncular_porcent >= 5.0001 && $muestras->herida_peduncular_porcent  <= 8.0){
            $notaCondicion    = '2';
             $causacondicion   = 'HERIDA PEDUNCULAR';
        } else if($muestras->herida_abierta_porcent >= 5.0001 && $muestras->herida_abierta_porcent  <= 8.0){
            $notaCondicion    = '2';
             $causacondicion   = 'HERIDAS ABIERTAS';
        } else if($muestras->herida_cicatrizada_porcent >= 10.0001 && $muestras->herida_cicatrizada_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'HERIDAS CICATRIZ.';
        } else if($muestras->machucon_porcent >= 10.0001 && $muestras->machucon_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'MACHUCONES';
        } else if($muestras->lenticelosis_porcent >= 5.0001 && $muestras->lenticelosis_porcent  <= 8.0){
            $notaCondicion    = '2';
             $causacondicion   = 'LENTICELOSIS';
        } else if($muestras->pardeamiento_interno_porcent > 0 && $muestras->pardeamiento_interno_porcent  <= 3.0){
            $notaCondicion    = '2';
            $causacondicion   = 'PARDEAMIENTO INTERNO';
        } else if($muestras->partidura_peduncular_porcent >= 10.0001 && $muestras->partidura_peduncular_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'PARTIDURA PEDUNCULAR';
        } else if($muestras->pudriciones_porcent > 0 && $muestras->pudriciones_porcent  <= 2.0){
            $notaCondicion    = '2';
            $causacondicion   = 'PUDRICION';
        } else if($muestras->pulgon_lanigero_porcent >= 2.0001 && $muestras->pulgon_lanigero_porcent  <= 3.0){
            $notaCondicion    = '2';
            $causacondicion   = 'PULGON LANIGERO';
        } else if($muestras->quemadura_sol_porcent >= 10.0001 && $muestras->quemadura_sol_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'QUEMADURA DE SOL';
        } else if($muestras->sobremadurez_porcent >= 10.0001 && $muestras->sobremadurez_porcent  <= 15.0){
            $notaCondicion    = '2';
             $causacondicion   = 'SOBREMADUREZ';
        } else if($muestras->dano_tijera_porcent >= 5.0001 && $muestras->dano_tijera_porcent  <= 8.0){
            $notaCondicion    = '1';
             $causacondicion   = 'DAÑO TIJERAS';
        }



        //NOTA 3
        if($muestras->bitter_pit_porcent >= 3.01){
            $notaCondicion    = '3';
            $causacondicion   = 'BITTER PIT';
        } else if($muestras->chanchito_blanco_porcent >= 3.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'CHANCHITO BLANCO';
        } else if($muestras->corazon_acuoso_porcent >= 8.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'CORAZON ACUOSO';
        } else if($muestras->corazon_mohoso_porcent >= 3.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'CORAZON MOHOSO';
        } else if($muestras->dano_polilla_porcent > 0){
            $notaCondicion    = '3';
            $causacondicion   = 'DAÑO POLILLAS';
        } else if($muestras->desgarro_peduncular_porcent >= 15.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'DESGARRO PEDUN.';
        } else if($muestras->deshidratacion_fruto_porcent >= 8.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'DESHIDRATACION';
        } else if($muestras->escaldado_superficial_porcent >= 15.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'ESCALDADO SUPERFICIAL';
        } else if($muestras->escama_san_jose_porcent >= 3.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'ESCAMA S. JOSE';
        } else if($muestras->grietas_checking_porcent >= 15.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'GRIETAS CHECKING';
        } else if($muestras->grietas_cracking_porcent >= 15.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'GRIETAS CRACKING';
        } else if($muestras->grietas_flecking_porcent >= 15.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'GRIETAS FLECKING';
        } else if($muestras->herida_peduncular_porcent >= 8.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'HERIDA PEDUNCULAR';
        } else if($muestras->herida_abierta_porcent >= 8.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'HERIDAS ABIERTAS';
        } else if($muestras->herida_cicatrizada_porcent >= 15.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'HERIDAS CICATRIZ.';
        } else if($muestras->machucon_porcent >= 15.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'MACHUCONES';
        } else if($muestras->lenticelosis_porcent >= 8.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'LENTICELOSIS';
        } else if($muestras->pardeamiento_interno_porcent >= 3.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'PARDEAMIENTO INTERNO';
        } else if($muestras->partidura_peduncular_porcent >= 15.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'PARTIDURA PEDUNCULAR';
        } else if($muestras->pudriciones_porcent >= 2.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'PUDRICION';
        } else if($muestras->pulgon_lanigero_porcent >= 3.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'PULGON LANIGERO';
        } else if($muestras->quemadura_sol_porcent >= 15.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'QUEMADURA DE SOL';
        } else if($muestras->residuos_quimicos_porcent > 0){
            $notaCondicion    = '3';
            $causacondicion   = 'RESIDUOS QUIMICOS';
        } else if($muestras->sobremadurez_porcent >= 15.0001){
            $notaCondicion    = '3';
            $causacondicion   = 'SOBREMADUREZ';
        } else if($muestras->dano_tijera_porcent >= 8.0001){
            $notaCondicion    = '3';
             $causacondicion   = 'DAÑO TIJERAS';
        }




        $muestras->causa_calidad                                  = $causaCalidad;
        $muestras->nota_calidad                                   = $notaCalidad;
        $muestras->causa_condicion                                = $causacondicion;
        $muestras->nota_condicion                                 = $notaCondicion;
        $muestras->save();




         return back()
             ->with('Guardar-registro', 'ok');

     }





     //AGREGAR NUEVA MUESTRA INSPECCION
     public function SamplesNew($id)
     {

         //Temporada
         $temporada          = UsoTemporada::find(1);
         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;



         $recepciones         = ManzanaRecepcion::find($id);


          //Guardar Muestra
         $LastNum      = ManzanaRecepcionMuestra::where('temporada', $temporada->temporada)->where('recepcion_id', $recepciones->id)->latest()->first();

         if($LastNum == ""){
            $Numero    = 0+1;
            $tipo      = 'MUESTRA';

        }

        else{
            $Numero    = $LastNum->numero+1;
            $tipo      = 'CONTRAMUESTRA';

        }


         $muestras = new ManzanaRecepcionMuestra();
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
         $muestras->numero                    = $Numero;
         $muestras->tipo                      = $tipo;
         $muestras->recepcion_id              = $recepciones->id;
         $muestras->save();


         return redirect(url('Manzana/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
             ->with('New-muestra', 'ok');


     }





      //ELIMINAR MUESTRA INFORME
     public function SamplesDelete($id)
     {

         $muestras         =  ManzanaRecepcionMuestra::find($id);
         $imagenes         =  ManzanaRecepcionImagen::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $calibres         =  ManzanaRecepcionCalibre::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $temperaturas     =  ManzanaRecepcionTemperatura::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();



         foreach ($calibres as $cal) {
             $calibresDelete = ManzanaRecepcionCalibre::where('id', $cal->id)->where('numero', $muestras->numero)->first();
             $calibresDelete->delete();
         }

         foreach ($temperaturas as $temp) {
             $temperaturasDelete = ManzanaRecepcionTemperatura::where('id', $temp->id)->where('numero', $muestras->numero)->first();
             $temperaturasDelete->delete();
         }

         foreach ($imagenes as $delete) {
             $imagenesDelete = ManzanaRecepcionImagen::where('id', $delete->id)->where('numero', $muestras->numero)->first();
             if(Storage::delete($imagenesDelete->imagen)){
                 $imagenesDelete->delete();
             }
         }


         $muestras->delete();

         return back()
             ->with('Delete-registro', 'ok');


     }





}
