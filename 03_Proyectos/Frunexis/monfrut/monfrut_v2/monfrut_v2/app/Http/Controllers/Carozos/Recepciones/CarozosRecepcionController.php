<?php

namespace App\Http\Controllers\Carozos\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Recepciones\CarozosRecepcion;
use App\Models\Carozos\Recepciones\CarozosRecepcionCalibre;
use App\Models\Carozos\Recepciones\CarozosRecepcionFirmeza;
use App\Models\Carozos\Recepciones\CarozosRecepcionImagen;
use App\Models\Carozos\Recepciones\CarozosRecepcionMuestra;
use App\Models\Carozos\Recepciones\CarozosRecepcionTemperatura;
use App\Models\Data\Inspector;
use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;



class CarozosRecepcionController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }





    //INDEX RECEPCIONES MONFRUT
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
        $especies            = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', $exportadoras->id)->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount        = Planta::count();



         //Request
         $RequestProductores            = $request->productor_id;
         $RequestCSG                    = $request->csg;
         $RequestVariedades             = $request->variedad_id;
         $RequestExportadoras           = $request->exportadora_id;
         $RequestLotes                  = $request->lote;
         $RequestGuias                  = $request->guia;


        $recepciones   = CarozosRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadoras->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(10);





       return view('Carozos.Recepciones.IndexMonfrut')
            ->with('exportadoras', $exportadoras)
            ->with('productores', $productores)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('recepciones', $recepciones)
            ->with('inspectores', $inspectores)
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


        $exportadoras        =  Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();
        $productores         = Productor::where('exportadora_id', '!=', 1)->where('estado', 'Activo')->get();
        $especies            = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $variedades          = Variedad::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
        $inspectores         = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $csgList             = ProductorCampo::orderBy('nombre')->where('exportadora_id', '!=', 1)->where('estado', 'Activo')->get();
        $plantas             = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount        = Planta::count();



         //Request
         $RequestProductores            = $request->productor_id;
         $RequestCSG                    = $request->csg;
         $RequestVariedades             = $request->variedad_id;
         $RequestExportadoras           = $request->exportadora_id;
         $RequestLotes                  = $request->lote;
         $RequestGuias                  = $request->guia;


        $recepciones   = CarozosRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', '!=', 1)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(10);





       return view('Carozos.Recepciones.IndexClientes')
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies)
            ->with('variedades', $variedades)
            ->with('productores', $productores)
            ->with('csgList', $csgList)
            ->with('recepciones', $recepciones)
            ->with('inspectores', $inspectores)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount);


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
            $recepcionExist       = CarozosRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->count();
        } else {
            $recepcionExist       = 0;
        }




        if($recepcionExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $recepciones = new CarozosRecepcion();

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
            $recepciones->planta                     = $request->planta;
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->prefrio                    = $request->prefrio;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->estado_email               = '';
            $recepciones->estado                     = 'Activo';
            $recepciones->save();


            $recepcionFind = CarozosRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->save();



            //Guardar Muestra
            $LastNum      = CarozosRecepcionMuestra::where('temporada', $temporada->temporada)->where('recepcion_id', $recepciones->id)->latest()->first();

            if($LastNum == ""){
                $Numero    = 0+1;
                $tipo      = 'MUESTRA';

            }

            else{
                $Numero    = $LastNum->numero+1;
                $tipo      = 'CONTRAMUESTRA';

            }



            $muestras = new CarozosRecepcionMuestra();
            $muestras->temporada                  = $temporada->temporada;
            $muestras->codigo                     = $recepcionFind->codigo;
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
            $muestras->tipo                       = $tipo;
            $muestras->recepcion_id               = $recepciones->id;
            $muestras->save();



            return redirect(url('Carozos/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
                 ->with('Guardar-registro', 'ok');


        }







    }







    //ELIMINAR RECEPCION
    public function Delete($id)
    {

        $imagenes =  CarozosRecepcionImagen::where('recepcion_id', $id)->get();

        foreach ($imagenes as $delete) {

            $imagenesDelete = CarozosRecepcionImagen::where('id', $delete->id)->first();
             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }

         }

         $recepciones  = CarozosRecepcion::find($id);
         $recepciones->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }








     //****************************************INFORMACIÓN GENERAL************************************************ */
     //INFORMACION INFORME
     public function Info($id)
     {

         $recepciones     = CarozosRecepcion::find($id);
         $muestras        = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
         $especies        = Especie::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();
         $variedades      = Variedad::orderBy('nombre')->where('familia', 'CAROZOS')->where('estado', 'Activo')->get();




        $productores      = Productor::where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $csgList          = ProductorCampo::orderBy('nombre')->where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $exportadoras     = Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();

        $inspectores      = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();




         return view('Carozos.Recepciones.Informacion')
             ->with('recepciones', $recepciones)
             ->with('muestras', $muestras)
             ->with('especies', $especies)
             ->with('variedades', $variedades)
             ->with('inspectores', $inspectores)
             ->with('productores', $productores)
             ->with('csgList', $csgList)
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
        $recepciones        = CarozosRecepcion::find($id);
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productores        = Productor::find($request->productor_id);
        $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);


        //Códigos
        $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedades->nombre)->substr(0, 1);


        if($request->lote != ""){
            $recepcionExist       = CarozosRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->where('id', '!=', $recepciones->id)->count();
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
            $recepciones->planta                     = $request->planta;
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->prefrio                    = $request->prefrio;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->estado                     = $request->estado;
            $recepciones->save();


            $recepcionFind = CarozosRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->save();



            //Muestra
            CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)
            ->update([
                "temporada"                    => $recepciones->temporada,
                "codigo"                       => $recepcionFind->codigo,
                "exportadora_id"               => $recepciones->exportadora_id,
                "exportadora"                  => $recepciones->exportadora,
                "productor_id"                 => $recepciones->productor_id,
                "productor"                    => $recepciones->productor,
                "campo_id"                     => $recepciones->campo_id,
                "campo"                        => $recepciones->campo,
                "csg"                          => $recepciones->csg,
                "especie_id"                   => $recepciones->especie_id,
                "especie"                      => $recepciones->especie,
                "variedad_id"                  => $recepciones->variedad_id,
                "variedad"                     => $recepciones->variedad,
                "fecha_cosecha"                => $recepciones->fecha_cosecha,
                "fecha_recepcion"              => $recepciones->fecha_recepcion,
                "fecha_inspeccion"             => $recepciones->fecha_inspeccion,
                "lote"                         => $recepciones->lote,
                "guia"                         => $recepciones->guia,
                "bins"                         => $recepciones->bins,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,
            ]);


        //Calibre
        CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)
        ->update([

               "temporada"                    => $recepciones->temporada,
                "codigo"                       => $recepcionFind->codigo,
                "exportadora_id"               => $recepciones->exportadora_id,
                "exportadora"                  => $recepciones->exportadora,
                "productor_id"                 => $recepciones->productor_id,
                "productor"                    => $recepciones->productor,
                "campo_id"                     => $recepciones->campo_id,
                "campo"                        => $recepciones->campo,
                "csg"                          => $recepciones->csg,
                "especie_id"                   => $recepciones->especie_id,
                "especie"                      => $recepciones->especie,
                "variedad_id"                  => $recepciones->variedad_id,
                "variedad"                     => $recepciones->variedad,
                "fecha_cosecha"                => $recepciones->fecha_cosecha,
                "fecha_recepcion"              => $recepciones->fecha_recepcion,
                "fecha_inspeccion"             => $recepciones->fecha_inspeccion,
                "lote"                         => $recepciones->lote,
                "guia"                         => $recepciones->guia,
                "bins"                         => $recepciones->bins,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,

        ]);


        //Temperaturas
        CarozosRecepcionTemperatura::where('recepcion_id', $recepciones->id)
        ->update([

            "temporada"                    => $recepciones->temporada,
            "codigo"                       => $recepcionFind->codigo,
            "exportadora_id"               => $recepciones->exportadora_id,
            "exportadora"                  => $recepciones->exportadora,
            "productor_id"                 => $recepciones->productor_id,
            "productor"                    => $recepciones->productor,
            "campo_id"                     => $recepciones->campo_id,
            "campo"                        => $recepciones->campo,
            "csg"                          => $recepciones->csg,
            "especie_id"                   => $recepciones->especie_id,
            "especie"                      => $recepciones->especie,
            "variedad_id"                  => $recepciones->variedad_id,
            "variedad"                     => $recepciones->variedad,
            "fecha_cosecha"                => $recepciones->fecha_cosecha,
            "fecha_recepcion"              => $recepciones->fecha_recepcion,
            "fecha_inspeccion"             => $recepciones->fecha_inspeccion,
            "lote"                         => $recepciones->lote,
            "guia"                         => $recepciones->guia,
            "bins"                         => $recepciones->bins,
            "sdp"                          => $recepciones->sdp,
            "planta"                       => $recepciones->planta,

        ]);



        //Firmeza
        CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)
        ->update([

            "temporada"                    => $recepciones->temporada,
            "codigo"                       => $recepcionFind->codigo,
            "exportadora_id"               => $recepciones->exportadora_id,
            "exportadora"                  => $recepciones->exportadora,
            "productor_id"                 => $recepciones->productor_id,
            "productor"                    => $recepciones->productor,
            "campo_id"                     => $recepciones->campo_id,
            "campo"                        => $recepciones->campo,
            "csg"                          => $recepciones->csg,
            "especie_id"                   => $recepciones->especie_id,
            "especie"                      => $recepciones->especie,
            "variedad_id"                  => $recepciones->variedad_id,
            "variedad"                     => $recepciones->variedad,
            "fecha_cosecha"                => $recepciones->fecha_cosecha,
            "fecha_recepcion"              => $recepciones->fecha_recepcion,
            "fecha_inspeccion"             => $recepciones->fecha_inspeccion,
            "lote"                         => $recepciones->lote,
            "guia"                         => $recepciones->guia,
            "bins"                         => $recepciones->bins,
            "sdp"                          => $recepciones->sdp,
            "planta"                       => $recepciones->planta,

        ]);




            return back()
                ->with('Update-registro', 'ok');


        }




     }















    //****************************************MUESTRAS************************************************ */
    public function Samples($id, $muestra)
    {

        $recepciones     = CarozosRecepcion::find($id);
        $muestraFisrt    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras        = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes        = CarozosRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenCount     = CarozosRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();


        //Calibres
        $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->count();
        if($CalibresVariedad > 0){
            $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->get();
        } else {
            $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('estado', 'Activo')->get();
        }

        $calibresCount         = CarozosRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '>', 0)->count();


        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = CarozosRecepcionCalibre::groupBy('calibre', 'numero_orden')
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



        //FIRMEZAS
        $firmezasCount         = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->count();
        $colorCubrimiento      = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_cubrimiento');
        $colorFondo            = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_fondo');
        $FirmezaHombros        = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_hombros');
        $Mejilla_1             = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('mejilla_1');
        $Mejilla_2             = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('mejilla_2');
        $FirmezaPunta          = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_punta');
        $FirmezaSutura         = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_sutura');
        $BrixAvg               = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('brix');

        $firmezasSinDatos      = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)
            ->where('color_cubrimiento', NULL)
            ->orWhere('firmeza_hombros', NULL)
            ->orWhere('mejilla_1', NULL)
            ->orWhere('mejilla_2', NULL)
            ->orWhere('firmeza_punta', NULL)
            ->orWhere('firmeza_sutura', NULL)
            ->orWhere('brix', NULL)
            ->count();



        //Temperaturas
        //Muestras Firmezas
        $TemperaturasSampleCount     = CarozosRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = CarozosRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $muestrasTemperaturas        = CarozosRecepcionTemperatura::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();






        return view('Carozos.Recepciones.Muestra', $dataCalibres)
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('calibres', $calibres)
            ->with('calibresCount', $calibresCount)
            ->with('calibresResult', $calibresResult)
            //TEMPERATURAS
            ->with('TemperaturasSampleCount', $TemperaturasSampleCount)
            ->with('muestrasTemperaturas', $muestrasTemperaturas)
            ->with('TemperaturasIncompletos', $TemperaturasIncompletos)
            //Firmezas
            ->with('colorCubrimiento', $colorCubrimiento)
            ->with('colorFondo', $colorFondo)
            ->with('FirmezaHombros', $FirmezaHombros)
            ->with('Mejilla_1', $Mejilla_1)
            ->with('Mejilla_2', $Mejilla_2)
            ->with('FirmezaPunta', $FirmezaPunta)
            ->with('FirmezaSutura', $FirmezaSutura)
            ->with('BrixAvg', $BrixAvg)
            ->with('firmezasCount', $firmezasCount)
            ->with('firmezasSinDatos', $firmezasSinDatos);


    }








     //UPDATE MUESTRAS
     public function SamplesUpdate(Request $request, $id)
     {



         $recepciones          = CarozosRecepcion::find($id);
         $muestraFisrt         = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();
         $muestra              = $muestraFisrt->numero;

         $muestraFisrt->frutos_muestra                               = $request->frutos_muestra;


         //CALIDAD
         $muestraFisrt->falta_cubrimiento                            = $request->falta_cubrimiento;
         $muestraFisrt->falta_cubrimiento_porcent                    = $request->falta_cubrimiento_porcent;
         $muestraFisrt->deformes                                     = $request->deformes;
         $muestraFisrt->deformes_porcent                             = $request->deformes_porcent;
         $muestraFisrt->manchas                                      = $request->manchas;
         $muestraFisrt->manchas_porcent                              = $request->manchas_porcent;
         $muestraFisrt->golpe_sol                                    = $request->golpe_sol;
         $muestraFisrt->golpe_sol_porcent                            = $request->golpe_sol_porcent;
         $muestraFisrt->russet                                       = $request->russet;
         $muestraFisrt->russet_porcent                               = $request->russet_porcent;
         $muestraFisrt->precalibre                                   = $request->precalibre;
         $muestraFisrt->precalibre_porcent                           = $request->precalibre_porcent;
         $muestraFisrt->roce                                         = $request->roce;
         $muestraFisrt->roce_porcent                                 = $request->roce_porcent;
         $muestraFisrt->fondo_verde                                  = $request->fondo_verde;
         $muestraFisrt->fondo_verde_porcent                          = $request->fondo_verde_porcent;
         $muestraFisrt->virosis                                      = $request->virosis;
         $muestraFisrt->virosis_porcent                              = $request->virosis_porcent;
         $muestraFisrt->goma_externa                                 = $request->goma_externa;
         $muestraFisrt->goma_externa_porcent                         = $request->goma_externa_porcent;
         $muestraFisrt->inking                                       = $request->inking;
         $muestraFisrt->inking_porcent                               = $request->inking_porcent;
         $muestraFisrt->ramaleo                                      = $request->ramaleo;
         $muestraFisrt->ramaleo_porcent                              = $request->ramaleo_porcent;
         $muestraFisrt->otros_calidad                                = $request->otros_calidad;
         $muestraFisrt->otros_calidad_porcent                        = $request->otros_calidad_porcent;
         $muestraFisrt->sum_calidad                                  = $request->sum_calidad;
         $muestraFisrt->sum_calidad_porcent                          = $request->sum_calidad_porcent;



         //CONDICION
         $muestraFisrt->chanchito_blanco                             = $request->chanchito_blanco;
         $muestraFisrt->chanchito_blanco_porcent                     = $request->chanchito_blanco_porcent;
         $muestraFisrt->dano_polilla                                 = $request->dano_polilla;
         $muestraFisrt->dano_polilla_porcent                         = $request->dano_polilla_porcent;
         $muestraFisrt->deshidratacion                               = $request->deshidratacion;
         $muestraFisrt->deshidratacion_porcent                       = $request->deshidratacion_porcent;
         $muestraFisrt->escamas                                      = $request->escamas;
         $muestraFisrt->escamas_porcent                              = $request->escamas_porcent;
         $muestraFisrt->heridas                                      = $request->heridas;
         $muestraFisrt->heridas_porcent                              = $request->heridas_porcent;
         $muestraFisrt->heridas_cicatrizadas                         = $request->heridas_cicatrizadas;
         $muestraFisrt->heridas_cicatrizadas_porcent                 = $request->heridas_cicatrizadas_porcent;
         $muestraFisrt->machucones                                   = $request->machucones;
         $muestraFisrt->machucones_porcent                           = $request->machucones_porcent;
         $muestraFisrt->pudricion                                    = $request->pudricion;
         $muestraFisrt->pudricion_porcent                            = $request->pudricion_porcent;
         $muestraFisrt->residuos_productos                           = $request->residuos_productos;
         $muestraFisrt->residuos_productos_porcent                   = $request->residuos_productos_porcent;
         $muestraFisrt->fruta_blanda                                 = $request->fruta_blanda;
         $muestraFisrt->fruta_blanda_porcent                         = $request->fruta_blanda_porcent;
         $muestraFisrt->desgarro_peduncular                          = $request->desgarro_peduncular;
         $muestraFisrt->desgarro_peduncular_porcent                  = $request->desgarro_peduncular_porcent;
         $muestraFisrt->quemadura_sol                                = $request->quemadura_sol;
         $muestraFisrt->quemadura_sol_porcent                        = $request->quemadura_sol_porcent;
         $muestraFisrt->carozo_partido                               = $request->carozo_partido;
         $muestraFisrt->carozo_partido_porcent                       = $request->carozo_partido_porcent;
         $muestraFisrt->grieta_crecimiento                           = $request->grieta_crecimiento;
         $muestraFisrt->grieta_crecimiento_porcent                   = $request->grieta_crecimiento_porcent;
         $muestraFisrt->dano_trips                                   = $request->dano_trips;
         $muestraFisrt->dano_trips_porcent                           = $request->dano_trips_porcent;
         $muestraFisrt->hombros_blandos                              = $request->hombros_blandos;
         $muestraFisrt->hombros_blandos_porcent                      = $request->hombros_blandos_porcent;
         $muestraFisrt->punta_blanda                                 = $request->punta_blanda;
         $muestraFisrt->punta_blanda_porcent                         = $request->punta_blanda_porcent;
         $muestraFisrt->sutura_abierta                               = $request->sutura_abierta;
         $muestraFisrt->sutura_abierta_porcent                       = $request->sutura_abierta_porcent;
         $muestraFisrt->dano_mecanico                                = $request->dano_mecanico;
         $muestraFisrt->dano_mecanico_porcent                        = $request->dano_mecanico_porcent;
         $muestraFisrt->otros_condicion                              = $request->otros_condicion;
         $muestraFisrt->otros_condicion_porcent                      = $request->otros_condicion_porcent;
         $muestraFisrt->descuento_extra                              = $request->descuento_extra;
         $muestraFisrt->descuento_extra_porcent                      = $request->descuento_extra_porcent;
         $muestraFisrt->descuento_extra_nombre                       = $request->descuento_extra_nombre;
         $muestraFisrt->sum_condicion                                = $request->sum_condicion;
         $muestraFisrt->sum_condicion_porcent                        = $request->sum_condicion_porcent;

         $muestraFisrt->observaciones                                = $request->observaciones;
         $muestraFisrt->exportable                                   = $request->exportable;
         $muestraFisrt->exportable_porcent                           = $request->exportable_porcent;
         $muestraFisrt->comercial                                    = $request->comercial;
         $muestraFisrt->comercial_porcent                            = $request->comercial_porcent;
         $muestraFisrt->recepcion_id                                 = $recepciones->id;
         $muestraFisrt->save();




          //NOTA REPORTE
        //NOTA A
        if($muestraFisrt->falta_cubrimiento_porcent >= 0 && $muestraFisrt->falta_cubrimiento_porcent  <= 20.0){
            $notaCalidad = 'A';
        } else if($muestraFisrt->deformes_porcent >= 0 && $muestraFisrt->deformes_porcent  <= 20.0){
            $notaCalidad = 'A';
        } else if($muestraFisrt->manchas_porcent >= 0 && $muestraFisrt->manchas_porcent  <= 15.0){
            $notaCalidad = 'A';
        } else if($muestraFisrt->golpe_sol_porcent >= 0 && $muestraFisrt->golpe_sol_porcent  <= 15.0){
            $notaCalidad = 'A';
        } else if($muestraFisrt->russet_porcent >= 0 && $muestraFisrt->russet_porcent  <= 20.0){
            $notaCalidad = 'A';
        } else if($muestraFisrt->precalibre_porcent >= 0 && $muestraFisrt->precalibre_porcent  <= 10.0){
            $notaCalidad = 'A';
        } else if($muestraFisrt->roce_porcent >= 0 && $muestraFisrt->roce_porcent  <= 10.0){
            $notaCalidad = 'A';
        } else if($muestraFisrt->fondo_verde_porcent >= 0 && $muestraFisrt->fondo_verde_porcent  <= 15.0){
            $notaCalidad = 'A';
        } else if($muestraFisrt->virosis_porcent >= 0 && $muestraFisrt->virosis_porcent  <= 10.0){
            $notaCalidad = 'A';
        } else if($muestraFisrt->inking_porcent >= 0 && $muestraFisrt->inking_porcent  <= 10.0){
            $notaCalidad = 'A';
        }

        //NOTA B
        if($muestraFisrt->falta_cubrimiento_porcent >= 20.0001 && $muestraFisrt->falta_cubrimiento_porcent  <= 25.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->deformes_porcent >= 20.0001 && $muestraFisrt->deformes_porcent  <= 25.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->manchas_porcent >= 15.0001 && $muestraFisrt->manchas_porcent  <= 20.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->golpe_sol_porcent >= 15.0001 && $muestraFisrt->golpe_sol_porcent  <= 20.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->russet_porcent >= 20.0001 && $muestraFisrt->russet_porcent  <= 25.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->precalibre_porcent >= 10.0001 && $muestraFisrt->precalibre_porcent  <= 15.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->roce_porcent >= 10.0001 && $muestraFisrt->roce_porcent  <= 15.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->fondo_verde_porcent >= 15.0001 && $muestraFisrt->fondo_verde_porcent  <= 20.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->virosis_porcent >= 10.0001 && $muestraFisrt->virosis_porcent  <= 15.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->goma_externa_porcent > 0 && $muestraFisrt->goma_externa_porcent  <= 2.0){
            $notaCalidad = 'B';
        } else if($muestraFisrt->inking_porcent >= 10.0001 && $muestraFisrt->inking_porcent  <= 15.0){
            $notaCalidad = 'B';
        }

        //NOTA C
        if($muestraFisrt->falta_cubrimiento_porcent >= 25.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->deformes_porcent >= 25.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->manchas_porcent >= 20.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->golpe_sol_porcent >= 20.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->russet_porcent >= 25.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->precalibre_porcent >= 15.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->roce_porcent >= 15.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->fondo_verde_porcent >= 20.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->virosis_porcent >= 15.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->goma_externa_porcent >= 2.0001){
            $notaCalidad = 'C';
        } else if($muestraFisrt->inking_porcent >= 15.0001){
            $notaCalidad = 'C';
        }




        //NOTAS CONDICION
        //NOTA 1
        if($muestraFisrt->chanchito_blanco_porcent >= 0 && $muestraFisrt->chanchito_blanco_porcent  <= 1.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->deshidratacion_porcent >= 0 && $muestraFisrt->deshidratacion_porcent  <= 3.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->escamas_porcent >= 0 && $muestraFisrt->escamas_porcent  <= 1.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->heridas_porcent >= 0 && $muestraFisrt->heridas_porcent  <= 5.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->heridas_cicatrizadas_porcent >= 0 && $muestraFisrt->heridas_cicatrizadas_porcent  <= 10.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->machucones_porcent >= 0 && $muestraFisrt->machucones_porcent  <= 10.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->fruta_blanda_porcent >= 0 && $muestraFisrt->fruta_blanda_porcent  <= 15.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->desgarro_peduncular_porcent >= 0 && $muestraFisrt->desgarro_peduncular_porcent  <= 15.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->quemadura_sol_porcent >= 0 && $muestraFisrt->quemadura_sol_porcent  <= 15.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->carozo_partido_porcent >= 0 && $muestraFisrt->carozo_partido_porcent  <= 10.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->grieta_crecimiento_porcent >= 0 && $muestraFisrt->grieta_crecimiento_porcent  <= 10.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->dano_trips_porcent >= 0 && $muestraFisrt->dano_trips_porcent  <= 10.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->hombros_blandos_porcent >= 0 && $muestraFisrt->hombros_blandos_porcent  <= 10.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->punta_blanda_porcent >= 0 && $muestraFisrt->punta_blanda_porcent  <= 10.0){
            $notaCondicion = '1';
        } else if($muestraFisrt->sutura_abierta_porcent >= 0 && $muestraFisrt->sutura_abierta_porcent  <= 10.0){
            $notaCondicion = '1';
        }

        //NOTA 2
        if($muestraFisrt->chanchito_blanco_porcent >= 1.01 && $muestraFisrt->chanchito_blanco_porcent  <= 3.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->deshidratacion_porcent >= 3.01 && $muestraFisrt->deshidratacion_porcent  <= 8.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->escamas_porcent >= 1.01 && $muestraFisrt->escamas_porcent  <= 3.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->heridas_porcent >= 5.01 && $muestraFisrt->heridas_porcent  <= 8.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->heridas_cicatrizadas_porcent >= 10.01 && $muestraFisrt->heridas_cicatrizadas_porcent  <= 15.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->machucones_porcent >= 10.01 && $muestraFisrt->machucones_porcent  <= 15.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->pudricion_porcent > 0 && $muestraFisrt->pudricion_porcent  <= 2.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->fruta_blanda_porcent >= 15.01 && $muestraFisrt->fruta_blanda_porcent  <= 20.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->desgarro_peduncular_porcent >= 15.01 && $muestraFisrt->desgarro_peduncular_porcent  <= 20.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->quemadura_sol_porcent >= 15.01 && $muestraFisrt->quemadura_sol_porcent  <= 20.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->carozo_partido_porcent >= 10.01 && $muestraFisrt->carozo_partido_porcent  <= 15.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->grieta_crecimiento_porcent >= 10.01 && $muestraFisrt->grieta_crecimiento_porcent  <= 15.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->dano_trips_porcent >= 10.01 && $muestraFisrt->dano_trips_porcent  <= 15.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->hombros_blandos_porcent >= 10.01 && $muestraFisrt->hombros_blandos_porcent  <= 15.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->punta_blanda_porcent >= 10.01 && $muestraFisrt->punta_blanda_porcent  <= 15.0){
            $notaCondicion = '2';
        } else if($muestraFisrt->sutura_abierta_porcent >= 10.01 && $muestraFisrt->sutura_abierta_porcent  <= 15.0){
            $notaCondicion = '2';
        }



        //NOTA 3
        if($muestraFisrt->chanchito_blanco_porcent >= 3.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->deshidratacion_porcent >= 8.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->escamas_porcent >= 3.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->heridas_porcent >= 8.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->heridas_cicatrizadas_porcent >= 15.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->machucones_porcent >= 15.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->pudricion_porcent >= 2.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->residuos_productos_porcent > 0){
            $notaCondicion = '3';
        } else if($muestraFisrt->fruta_blanda_porcent >= 20.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->desgarro_peduncular_porcent >= 20.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->quemadura_sol_porcent >= 20.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->carozo_partido_porcent >= 15.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->grieta_crecimiento_porcent >= 15.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->dano_trips_porcent >= 15.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->hombros_blandos_porcent >= 15.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->punta_blanda_porcent >= 15.01){
            $notaCondicion = '3';
        } else if($muestraFisrt->sutura_abierta_porcent >= 15.01){
            $notaCondicion = '3';
        }

        $muestraFisrt->nota_calidad                                   = $notaCalidad;
        $muestraFisrt->nota_condicion                                 = $notaCondicion;
        $muestraFisrt->save();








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



         $recepciones         = CarozosRecepcion::find($id);


          //Guardar Muestra
         $LastNum      = CarozosRecepcionMuestra::where('temporada', $temporada->temporada)->where('recepcion_id', $recepciones->id)->latest()->first();
         if($LastNum == ""){
           $Numero    = 0+1;
           $tipo      = 'MUESTRA';
         }
         else{
           $Numero    = $LastNum->numero+1;
           $tipo      = 'CONTRAMUESTRA';
         }


        $muestras = new CarozosRecepcionMuestra();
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
        $muestras->tipo                       = $tipo;
        $muestras->recepcion_id               = $recepciones->id;
        $muestras->save();


         return redirect(url('Carozos/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
             ->with('New-muestra', 'ok');

     }







     //ELIMINAR MUESTRA INFORME
     public function SamplesDelete($id)
     {


         $muestras         =  CarozosRecepcionMuestra::find($id);
         $imagenes         =  CarozosRecepcionImagen::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $calibres         =  CarozosRecepcionCalibre::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $temperaturas     =  CarozosRecepcionTemperatura::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $firmezas         =  CarozosRecepcionFirmeza::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();


         foreach ($calibres as $cal) {

             $calibresDelete = CarozosRecepcionCalibre::where('id', $cal->id)->where('numero', $muestras->numero)->first();
             $calibresDelete->delete();

         }

         foreach ($temperaturas as $temp) {

             $temperaturasDelete = CarozosRecepcionTemperatura::where('id', $temp->id)->where('numero', $muestras->numero)->first();
             $temperaturasDelete->delete();

         }

         foreach ($firmezas as $firm) {

             $firmezasDelete = CarozosRecepcionFirmeza::where('id', $firm->id)->where('numero', $muestras->numero)->first();
             $firmezasDelete->delete();

         }




         foreach ($imagenes as $delete) {

             $imagenesDelete = CarozosRecepcionImagen::where('id', $delete->id)->where('numero', $muestras->numero)->first();

             if(Storage::delete($imagenesDelete->imagen)){
                 $imagenesDelete->delete();
             }

         }


         $muestras->delete();


         return back()
             ->with('Delete-registro', 'ok');



     }




}
