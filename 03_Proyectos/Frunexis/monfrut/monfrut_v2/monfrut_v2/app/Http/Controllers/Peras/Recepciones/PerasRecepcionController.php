<?php

namespace App\Http\Controllers\Peras\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraCalibreVariedad;
use App\Models\Peras\Recepciones\PerasRecepcion;
use App\Models\Peras\Recepciones\PerasRecepcionCalibre;
use App\Models\Peras\Recepciones\PerasRecepcionFirmeza;
use App\Models\Peras\Recepciones\PerasRecepcionImagen;
use App\Models\Peras\Recepciones\PerasRecepcionMuestra;
use App\Models\Peras\Recepciones\PerasRecepcionTemperatura;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;





class PerasRecepcionController extends Controller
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
        $especies            = Especie::find(7);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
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


        $recepciones   = PerasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadoras->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(10);





       return view('Peras.Recepciones.IndexMonfrut')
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
        $especies            = Especie::find(7);
        $variedades          = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();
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


        $recepciones   = PerasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', '!=', 1)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(10);





       return view('Peras.Recepciones.IndexClientes')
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
            $recepcionExist       = PerasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->count();
        } else {
            $recepcionExist       = 0;
        }




        if($recepcionExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $recepciones = new PerasRecepcion();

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
            $recepciones->hora                       = $request->hora;
            $recepciones->sdp                        = $request->sdp;
            $recepciones->planta                     = $request->planta;
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->prefrio                    = $request->prefrio;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->estado_email               = '';
            $recepciones->estado                     = 'Activo';
            $recepciones->save();


            $recepcionFind = PerasRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->url                        = Str::uuid().'-'.$recepcionFind->id;
            $recepcionFind->save();



            //Guardar Muestra
            $LastNum      = PerasRecepcionMuestra::where('temporada', $temporada->temporada)->where('recepcion_id', $recepciones->id)->latest()->first();

            if($LastNum == ""){
                $Numero    = 0+1;
                $tipo      = 'MUESTRA';

            }

            else{
                $Numero    = $LastNum->numero+1;
                $tipo      = 'CONTRAMUESTRA';

            }



            $muestras = new PerasRecepcionMuestra();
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
            $muestras->hora                       = $recepciones->hora;
            $muestras->sdp                        = $recepciones->sdp;
            $muestras->planta                     = $recepciones->planta;
            $muestras->numero                     = $Numero;
            $muestras->tipo                       = $tipo;
            $muestras->recepcion_id               = $recepciones->id;
            $muestras->save();



            return redirect(url('Peras/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
                 ->with('Guardar-registro', 'ok');


        }







    }







    //ELIMINAR RECEPCION
    public function Delete($id)
    {

        $imagenes =  PerasRecepcionImagen::where('recepcion_id', $id)->get();

        foreach ($imagenes as $delete) {

            $imagenesDelete = PerasRecepcionImagen::where('id', $delete->id)->first();
             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }

         }

         $recepciones  = PerasRecepcion::find($id);
         $recepciones->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }








     //****************************************INFORMACIÓN GENERAL************************************************ */
     //INFORMACION INFORME
     public function Info($id)
     {

         $recepciones     = PerasRecepcion::find($id);
         $muestras        = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
         $especies        = Especie::find(7);
         $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->where('estado', 'Activo')->get();




        $productores      = Productor::where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $csgList          = ProductorCampo::orderBy('nombre')->where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $exportadoras     = Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();

        $inspectores      = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();




         return view('Peras.Recepciones.Informacion')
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
        $recepciones        = PerasRecepcion::find($id);
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productores        = Productor::find($request->productor_id);
        $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);


        //Códigos
        $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedades->nombre)->substr(0, 1);


        if($request->lote != ""){
            $recepcionExist       = PerasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->where('id', '!=', $recepciones->id)->count();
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
            $recepciones->hora                       = $request->hora;
            $recepciones->sdp                        = $request->sdp;
            $recepciones->planta                     = $request->planta;
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->prefrio                    = $request->prefrio;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->estado                     = $request->estado;
            $recepciones->save();


            $recepcionFind = PerasRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->save();



            //Muestra
            PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)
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
                "hora"                         => $recepciones->hora,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,
            ]);


        //Calibre
        PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)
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
                "hora"                         => $recepciones->hora,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,

        ]);


        //Temperaturas
        PerasRecepcionTemperatura::where('recepcion_id', $recepciones->id)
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
            "hora"                         => $recepciones->hora,
            "sdp"                          => $recepciones->sdp,
            "planta"                       => $recepciones->planta,

        ]);



        //Firmeza
        PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)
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
            "hora"                         => $recepciones->hora,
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

        $recepciones     = PerasRecepcion::find($id);
        $muestraFisrt    = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras        = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes        = PerasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenCount     = PerasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();


        //Calibres
        $CalibresVariedad   = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->count();
        if($CalibresVariedad > 0){
            $calibres           = ExportadoraCalibreVariedad::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('variedad_id', $recepciones->variedad_id)->where('estado', 'Activo')->get();
        } else {
            $calibres           = ExportadoraCalibreEspecie::where('exportadora_id', $recepciones->exportadora_id)->where('especie_id', $recepciones->especie_id)->where('estado', 'Activo')->get();
        }

        $calibresCount         = PerasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('peso_fruto', '>', 0)->count();


        //dataCalibres
        $dataCalibres      = [];
        $calibresResult    = PerasRecepcionCalibre::groupBy('calibre', 'numero_orden')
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



        //FIRMEZAS
        $firmezasCount         = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->count();
        $colorCubrimiento      = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('color_cubrimiento', '>', 0)->avg('color_cubrimiento');
        $colorFondo            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('color_fondo', '>', 0)->avg('color_fondo');
        $firmezaMin            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('firmeza_min', '>', 0)->avg('firmeza_min');
        $firmezaMax            = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('firmeza_max', '>', 0)->avg('firmeza_max');
        $BrixAvg               = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->where('brix', '>', 0)->avg('brix');



        $firmezasSinDatos      = PerasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)
            ->where('color_cubrimiento', NULL)
            ->orWhere('firmeza_min', NULL)
            ->orWhere('firmeza_max', NULL)
            ->orWhere('brix', NULL)
            ->count();






        //Temperaturas
        //Muestras Firmezas
        $TemperaturasSampleCount     = PerasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = PerasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $muestrasTemperaturas        = PerasRecepcionTemperatura::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();






        return view('Peras.Recepciones.Muestra', $dataCalibres)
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
            ->with('firmezaMin', $firmezaMin)
            ->with('firmezaMax', $firmezaMax)
            ->with('BrixAvg', $BrixAvg)
            ->with('firmezasCount', $firmezasCount)
            ->with('firmezasSinDatos', $firmezasSinDatos);


    }








     //UPDATE MUESTRAS
     public function SamplesUpdate(Request $request, $id)
     {



         $recepciones          = PerasRecepcion::find($id);
         $muestraFisrt         = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();
         $muestra              = $muestraFisrt->numero;

         $muestraFisrt->frutos_muestra                               = $request->frutos_muestra;
         $muestraFisrt->agregar_categoria                            = $request->agregar_categoria;


         //CALIDAD
         $muestraFisrt->sobre_calibre                            = $request->sobre_calibre;
         $muestraFisrt->sobre_calibre_porcent                    = $request->sobre_calibre_porcent;
         $muestraFisrt->precalibre                               = $request->precalibre;
         $muestraFisrt->precalibre_porcent                       = $request->precalibre_porcent;


         $muestraFisrt->color_fondo_amarillo                     = $request->color_fondo_amarillo;
         $muestraFisrt->color_fondo_amarillo_porcent             = $request->color_fondo_amarillo_porcent;
         $muestraFisrt->dano_granizo                             = $request->dano_granizo;
         $muestraFisrt->dano_granizo_porcent                     = $request->dano_granizo_porcent;
         $muestraFisrt->dano_helada                              = $request->dano_helada;
         $muestraFisrt->dano_helada_porcent                      = $request->dano_helada_porcent;
         $muestraFisrt->falta_color_cubrimiento                  = $request->falta_color_cubrimiento;
         $muestraFisrt->falta_color_cubrimiento_porcent          = $request->falta_color_cubrimiento_porcent;
         $muestraFisrt->deformes                                 = $request->deformes;
         $muestraFisrt->deformes_porcent                         = $request->deformes_porcent;
         $muestraFisrt->golpe_sol                                = $request->golpe_sol;
         $muestraFisrt->golpe_sol_porcent                        = $request->golpe_sol_porcent;
         $muestraFisrt->litiasis                                 = $request->litiasis;
         $muestraFisrt->litiasis_porcent                         = $request->litiasis_porcent;
         $muestraFisrt->manchas                                  = $request->manchas;
         $muestraFisrt->manchas_porcent                          = $request->manchas_porcent;
         $muestraFisrt->ramaleo                                  = $request->ramaleo;
         $muestraFisrt->ramaleo_porcent                          = $request->ramaleo_porcent;
         $muestraFisrt->roce                                     = $request->roce;
         $muestraFisrt->roce_porcent                             = $request->roce_porcent;
         $muestraFisrt->russet                                   = $request->russet;
         $muestraFisrt->russet_porcent                           = $request->russet_porcent;
         $muestraFisrt->extra_calidad                            = $request->extra_calidad;
         $muestraFisrt->extra_calidad_porcent                    = $request->extra_calidad_porcent;
         $muestraFisrt->extra_calidad_nombre                     = Str::upper($request->extra_calidad_nombre);
         $muestraFisrt->otros_calidad                            = $request->otros_calidad;
         $muestraFisrt->otros_calidad_porcent                    = $request->otros_calidad_porcent;
         $muestraFisrt->sum_calidad                              = $request->sum_calidad;
         $muestraFisrt->sum_calidad_porcent                      = $request->sum_calidad_porcent;



         //CONDICION
         $muestraFisrt->chanchito_blanco                         = $request->chanchito_blanco;
         $muestraFisrt->chanchito_blanco_porcent                 = $request->chanchito_blanco_porcent;
         $muestraFisrt->dano_polilla                             = $request->dano_polilla;
         $muestraFisrt->dano_polilla_porcent                     = $request->dano_polilla_porcent;
         $muestraFisrt->desgarro_peduncular                      = $request->desgarro_peduncular;
         $muestraFisrt->desgarro_peduncular_porcent              = $request->desgarro_peduncular_porcent;
         $muestraFisrt->deshidratacion                           = $request->deshidratacion;
         $muestraFisrt->deshidratacion_porcent                   = $request->deshidratacion_porcent;
         $muestraFisrt->escamas                                  = $request->escamas;
         $muestraFisrt->escamas_porcent                          = $request->escamas_porcent;
         $muestraFisrt->grieta_crecimiento                       = $request->grieta_crecimiento;
         $muestraFisrt->grieta_crecimiento_porcent               = $request->grieta_crecimiento_porcent;
         $muestraFisrt->herida_peduncular                        = $request->herida_peduncular;
         $muestraFisrt->herida_peduncular_porcent                = $request->herida_peduncular_porcent;
         $muestraFisrt->herida_abierta                           = $request->herida_abierta;
         $muestraFisrt->herida_abierta_porcent                   = $request->herida_abierta_porcent;
         $muestraFisrt->herida_cicatrizada                       = $request->herida_cicatrizada;
         $muestraFisrt->herida_cicatrizada_porcent               = $request->herida_cicatrizada_porcent;
         $muestraFisrt->machucones                               = $request->machucones;
         $muestraFisrt->machucones_porcent                       = $request->machucones_porcent;
         $muestraFisrt->partiduras                               = $request->partiduras;
         $muestraFisrt->partiduras_porcent                       = $request->partiduras_porcent;
         $muestraFisrt->pudriciones                              = $request->pudriciones;
         $muestraFisrt->pudriciones_porcent                      = $request->pudriciones_porcent;
         $muestraFisrt->quemadura_sol                            = $request->quemadura_sol;
         $muestraFisrt->quemadura_sol_porcent                    = $request->quemadura_sol_porcent;
         $muestraFisrt->residuos_quimicos                        = $request->residuos_quimicos;
         $muestraFisrt->residuos_quimicos_porcent                = $request->residuos_quimicos_porcent;
         $muestraFisrt->sobremadurez                             = $request->sobremadurez;
         $muestraFisrt->sobremadurez_porcent                     = $request->sobremadurez_porcent;
         $muestraFisrt->dano_quimico                             = $request->dano_quimico;
         $muestraFisrt->dano_quimico_porcent                     = $request->dano_quimico_porcent;
         $muestraFisrt->extra_condicion                          = $request->extra_condicion;
         $muestraFisrt->extra_condicion_porcent                  = $request->extra_condicion_porcent;
         $muestraFisrt->extra_condicion_nombre                   = Str::upper($request->extra_condicion_nombre);
         $muestraFisrt->otros_condicion                          = $request->otros_condicion;
         $muestraFisrt->otros_condicion_porcent                  = $request->otros_condicion_porcent;
         $muestraFisrt->sum_condicion                            = $request->sum_condicion;
         $muestraFisrt->sum_condicion_porcent                    = $request->sum_condicion_porcent;

         $muestraFisrt->observaciones                            = $request->observaciones;
         $muestraFisrt->exportable                               = $request->exportable;
         $muestraFisrt->exportable_porcent                       = $request->exportable_porcent;
         $muestraFisrt->comercial                                = $request->comercial;
         $muestraFisrt->comercial_porcent                        = $request->comercial_porcent;

         $muestraFisrt->categoria_1                              = $request->categoria_1;
         $muestraFisrt->categoria_1_porcent                      = $request->categoria_1_porcent;
         $muestraFisrt->categoria_2                              = $request->categoria_2;
         $muestraFisrt->categoria_2_porcent                      = $request->categoria_2_porcent;
         $muestraFisrt->categoria_golden                         = $request->categoria_golden;
         $muestraFisrt->categoria_golden_porcent                 = $request->categoria_golden_porcent;
         $muestraFisrt->categoria_bosc                           = $request->categoria_bosc;
         $muestraFisrt->categoria_bosc_porcent                   = $request->categoria_bosc_porcent;

         $muestraFisrt->total_defectos_frutos                    = $request->total_defectos_frutos;
         $muestraFisrt->total_defectos_frutos_porcent            = $request->total_defectos_frutos_porcent;
         $muestraFisrt->recepcion_id                             = $recepciones->id;
         $muestraFisrt->save();




       //NOTA REPORTE
        //NOTA A
        if($muestraFisrt->color_fondo_amarillo_porcent >= 0 && $muestraFisrt->color_fondo_amarillo_porcent  <= 15.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'FONDO AMARILLO';
        } else if($muestraFisrt->dano_granizo_porcent >= 0 && $muestraFisrt->dano_granizo_porcent  <= 10.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'DAÑO GRANIZO';
        } else if($muestraFisrt->dano_helada_porcent >= 0 && $muestraFisrt->dano_helada_porcent  <= 15.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'DAÑO HELADAS';
        } else if($muestraFisrt->falta_color_cubrimiento_porcent >= 0 && $muestraFisrt->falta_color_cubrimiento_porcent  <= 15.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'FALTA C. CUBRIMIENTO';
        } else if($muestraFisrt->deformes_porcent >= 0 && $muestraFisrt->deformes_porcent  <= 20.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'DEFORMES';
        } else if($muestraFisrt->golpe_sol_porcent >= 0 && $muestraFisrt->golpe_sol_porcent  <= 10.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'GOLPE DE SOL';
        } else if($muestraFisrt->litiasis_porcent >= 0 && $muestraFisrt->litiasis_porcent  <= 15.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'LITIASIS';
        } else if($muestraFisrt->manchas_porcent >= 0 && $muestraFisrt->manchas_porcent  <= 15.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'MANCHAS';
        } else if($muestraFisrt->precalibre_porcent >= 0 && $muestraFisrt->precalibre_porcent  <= 10.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'PRECALIBRE';
        } else if($muestraFisrt->ramaleo_porcent >= 0 && $muestraFisrt->ramaleo_porcent  <= 10.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'RAMALEO';
        } else if($muestraFisrt->roce_porcent >= 0 && $muestraFisrt->roce_porcent  <= 10.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'ROCE';
        } else if($muestraFisrt->russet_porcent >= 0 && $muestraFisrt->russet_porcent  <= 15.0){
            $notaCalidad = 'A';
            $causaCalidad   = 'RUSSET';
        }



        //NOTA B
        if($muestraFisrt->color_fondo_amarillo_porcent >= 15.0001 && $muestraFisrt->color_fondo_amarillo_porcent  <= 25.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'FONDO AMARILLO';
        } else if($muestraFisrt->dano_granizo_porcent >= 10.0001 && $muestraFisrt->dano_granizo_porcent  <= 15.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'DAÑO GRANIZO';
        } else if($muestraFisrt->dano_helada_porcent >= 15.0001 && $muestraFisrt->dano_helada_porcent  <= 25.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'DAÑO HELADAS';
        } else if($muestraFisrt->falta_color_cubrimiento_porcent >= 15.0001 && $muestraFisrt->falta_color_cubrimiento_porcent  <= 25.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'FALTA C. CUBRIMIENTO';
        } else if($muestraFisrt->deformes_porcent >= 20.0001 && $muestraFisrt->deformes_porcent  <= 25.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'DEFORMES';
        } else if($muestraFisrt->golpe_sol_porcent >= 10.0001 && $muestraFisrt->golpe_sol_porcent  <= 15.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'GOLPE DE SOL';
        } else if($muestraFisrt->litiasis_porcent >= 15.0001 && $muestraFisrt->litiasis_porcent  <= 25.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'LITIASIS';
        } else if($muestraFisrt->manchas_porcent >= 15.0001 && $muestraFisrt->manchas_porcent  <= 25.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'MANCHAS';
        } else if($muestraFisrt->precalibre_porcent >= 10.0001 && $muestraFisrt->precalibre_porcent  <= 15.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'PRECALIBRE';
        } else if($muestraFisrt->ramaleo_porcent >= 10.0001 && $muestraFisrt->ramaleo_porcent  <= 15.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'RAMALEO';
        } else if($muestraFisrt->roce_porcent >= 10.0001 && $muestraFisrt->roce_porcent  <= 15.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'ROCE';
        } else if($muestraFisrt->russet_porcent >= 15.0001 && $muestraFisrt->russet_porcent  <= 25.0){
            $notaCalidad = 'B';
            $causaCalidad   = 'RUSSET';
        }


        //NOTA C
        if($muestraFisrt->color_fondo_amarillo_porcent >= 25.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'FONDO AMARILLO';
        } else if($muestraFisrt->dano_granizo_porcent >= 15.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'DAÑO GRANIZO';
        } else if($muestraFisrt->dano_helada_porcent >= 25.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'DAÑO HELADAS';
        } else if($muestraFisrt->falta_color_cubrimiento_porcent >= 25.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'FALTA C. CUBRIMIENTO';
        } else if($muestraFisrt->deformes_porcent >= 25.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'DEFORMES';
        } else if($muestraFisrt->golpe_sol_porcent >= 15.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'GOLPE DE SOL';
        } else if($muestraFisrt->litiasis_porcent >= 25.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'LITIASIS';
        } else if($muestraFisrt->manchas_porcent >= 25.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'MANCHAS';
        } else if($muestraFisrt->precalibre_porcent >= 15.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'PRECALIBRE';
        } else if($muestraFisrt->ramaleo_porcent >= 15.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'RAMALEO';
        } else if($muestraFisrt->roce_porcent >= 15.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'ROCE';
        } else if($muestraFisrt->russet_porcent >= 25.0001){
            $notaCalidad = 'C';
            $causaCalidad   = 'RUSSET';
        }







         //NOTAS CONDICION
        //NOTA 1
        if($muestraFisrt->chanchito_blanco_porcent >= 0 && $muestraFisrt->chanchito_blanco_porcent  <= 1.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'CHANCHITO BLANCO';
        } else if($muestraFisrt->desgarro_peduncular_porcent >= 0 && $muestraFisrt->desgarro_peduncular_porcent  <= 10.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'DESGARRO PEDUNCULAR';
        } else if($muestraFisrt->deshidratacion_porcent >= 0 && $muestraFisrt->deshidratacion_porcent  <= 3.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'DESHIDRATACION';
        } else if($muestraFisrt->escamas_porcent >= 0 && $muestraFisrt->escamas_porcent  <= 1.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'ESCAMAS';
        } else if($muestraFisrt->grieta_crecimiento_porcent >= 0 && $muestraFisrt->grieta_crecimiento_porcent  <= 10.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'GRIETA CRECIMIENTO';
        } else if($muestraFisrt->herida_peduncular_porcent >= 0 && $muestraFisrt->herida_peduncular_porcent  <= 5.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'HERIDA PEDUNCULAR';
        } else if($muestraFisrt->herida_abierta_porcent >= 0 && $muestraFisrt->herida_abierta_porcent  <= 5.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'HERIDAS ABIERTAS';
        } else if($muestraFisrt->herida_cicatrizada_porcent >= 0 && $muestraFisrt->herida_cicatrizada_porcent  <= 10.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'HERIDAS CICATRIZADAS';
        } else if($muestraFisrt->machucones_porcent >= 0 && $muestraFisrt->machucones_porcent  <= 10.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'MACHUCONES';
        } else if($muestraFisrt->quemadura_sol_porcent >= 0 && $muestraFisrt->quemadura_sol_porcent  <= 10.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'QUEMADURA DE SOL';
        } else if($muestraFisrt->sobremadurez_porcent >= 0 && $muestraFisrt->sobremadurez_porcent  <= 10.0){
            $notaCondicion    = '1';
            $causaCondicion   = 'SOBREMADUREZ';
        }


        //NOTA 2
        if($muestraFisrt->chanchito_blanco_porcent >= 1.0001 && $muestraFisrt->chanchito_blanco_porcent  <= 3.0){
            $notaCondicion = '2';
            $causaCondicion   = 'CHANCHITO BLANCO';
        }else if($muestraFisrt->desgarro_peduncular_porcent >= 10.0001 && $muestraFisrt->desgarro_peduncular_porcent  <= 15.0){
            $notaCondicion = '2';
            $causaCondicion   = 'DESGARRO PEDUNCULAR';
        } else if($muestraFisrt->deshidratacion_porcent >= 3.0001 && $muestraFisrt->deshidratacion_porcent  <= 8.0){
            $notaCondicion = '2';
            $causaCondicion   = 'DESHIDRATACION';
        } else if($muestraFisrt->escamas_porcent >= 1.0001 && $muestraFisrt->escamas_porcent  <= 3.0){
            $notaCondicion = '2';
            $causaCondicion   = 'ESCAMAS';
        } else if($muestraFisrt->grieta_crecimiento_porcent >= 10.0001 && $muestraFisrt->grieta_crecimiento_porcent  <= 15.0){
            $notaCondicion = '2';
            $causaCondicion   = 'GRIETA CRECIMIENTO';
        } else if($muestraFisrt->herida_peduncular_porcent >= 5.0001 && $muestraFisrt->herida_peduncular_porcent  <= 8.0){
            $notaCondicion = '2';
            $causaCondicion   = 'HERIDA PEDUNCULAR';
        } else if($muestraFisrt->herida_abierta_porcent >= 5.0001 && $muestraFisrt->herida_abierta_porcent  <= 8.0){
            $notaCondicion = '2';
            $causaCondicion   = 'HERIDAS ABIERTAS';
        } else if($muestraFisrt->herida_cicatrizada_porcent >= 10.0001 && $muestraFisrt->herida_cicatrizada_porcent  <= 15.0){
            $notaCondicion = '2';
            $causaCondicion   = 'HERIDAS CICATRIZADAS';
        } else if($muestraFisrt->machucones_porcent >= 10.0001 && $muestraFisrt->machucones_porcent  <= 15.0){
            $notaCondicion = '2';
            $causaCondicion   = 'MACHUCONES';
        } else if($muestraFisrt->pudriciones_porcent > 0 && $muestraFisrt->pudriciones_porcent  <= 2.0){
            $notaCondicion = '2';
            $causaCondicion   = 'PUDRICION';
        } else if($muestraFisrt->quemadura_sol_porcent >= 10.0001 && $muestraFisrt->quemadura_sol_porcent  <= 15.0){
            $notaCondicion = '2';
            $causaCondicion   = 'QUEMADURA DE SOL';
        } else if($muestraFisrt->sobremadurez_porcent >= 10.0001 && $muestraFisrt->sobremadurez_porcent  <= 15.0){
            $notaCondicion = '2';
            $causaCondicion   = 'SOBREMADUREZ';
        }


        //NOTA 3
        if($muestraFisrt->chanchito_blanco_porcent >= 3.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'CHANCHITO BLANCO';
        } else if($muestraFisrt->dano_polilla_porcent > 0){
            $notaCondicion = '3';
            $causaCondicion   = 'DAÑO POLILLAS';
        } else if($muestraFisrt->desgarro_peduncular_porcent >= 15.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'DESGARRO PEDUNCULAR';
        } else if($muestraFisrt->deshidratacion_porcent >= 8.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'DESHIDRATACION';
        } else if($muestraFisrt->escamas_porcent >= 3.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'ESCAMAS';
        } else if($muestraFisrt->grieta_crecimiento_porcent >= 15.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'GRIETA CRECIMIENTO';
        } else if($muestraFisrt->herida_peduncular_porcent >= 8.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'HERIDA PEDUNCULAR';
        } else if($muestraFisrt->herida_abierta_porcent >= 8.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'HERIDAS ABIERTAS';
        } else if($muestraFisrt->herida_cicatrizada_porcent >= 15.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'HERIDAS CICATRIZADAS';
        } else if($muestraFisrt->machucones_porcent >= 15.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'MACHUCONES';
        } else if($muestraFisrt->pudriciones_porcent > 2.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'PUDRICION';
        } else if($muestraFisrt->quemadura_sol_porcent >= 15.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'QUEMADURA DE SOL';
        } else if($muestraFisrt->residuos_quimicos_porcent > 0){
            $notaCondicion = '3';
            $causaCondicion   = 'RESIDUOS QUIMICOS';
        }  else if($muestraFisrt->dano_quimico_porcent > 0){
            $notaCondicion = '3';
            $causaCondicion   = 'DAÑO QUIMICO';
        }  else if($muestraFisrt->sobremadurez_porcent >= 15.0001){
            $notaCondicion = '3';
            $causaCondicion   = 'SOBREMADUREZ';
        }




        $muestraFisrt->causa_calidad                                  = $causaCalidad;
        $muestraFisrt->nota_calidad                                   = $notaCalidad;
        $muestraFisrt->causa_condicion                                = $causaCondicion;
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



         $recepciones         = PerasRecepcion::find($id);


          //Guardar Muestra
         $LastNum      = PerasRecepcionMuestra::where('recepcion_id', $recepciones->id)->latest()->first();
         if($LastNum == ""){
           $Numero    = 0+1;
           $tipo      = 'MUESTRA';
         }
         else{
           $Numero    = $LastNum->numero+1;
           $tipo      = 'CONTRAMUESTRA';
         }


        $muestras = new PerasRecepcionMuestra();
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
        $muestras->tipo                       = $tipo;
        $muestras->recepcion_id               = $recepciones->id;
        $muestras->save();


         return redirect(url('Peras/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
             ->with('New-muestra', 'ok');

     }







     //ELIMINAR MUESTRA INFORME
     public function SamplesDelete($id)
     {


         $muestras         =  PerasRecepcionMuestra::find($id);
         $imagenes         =  PerasRecepcionImagen::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $calibres         =  PerasRecepcionCalibre::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $temperaturas     =  PerasRecepcionTemperatura::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $firmezas         =  PerasRecepcionFirmeza::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();


         foreach ($calibres as $cal) {

             $calibresDelete = PerasRecepcionCalibre::where('id', $cal->id)->where('numero', $muestras->numero)->first();
             $calibresDelete->delete();

         }

         foreach ($temperaturas as $temp) {

             $temperaturasDelete = PerasRecepcionTemperatura::where('id', $temp->id)->where('numero', $muestras->numero)->first();
             $temperaturasDelete->delete();

         }

         foreach ($firmezas as $firm) {

             $firmezasDelete = PerasRecepcionFirmeza::where('id', $firm->id)->where('numero', $muestras->numero)->first();
             $firmezasDelete->delete();

         }




         foreach ($imagenes as $delete) {

             $imagenesDelete = PerasRecepcionImagen::where('id', $delete->id)->where('numero', $muestras->numero)->first();

             if(Storage::delete($imagenesDelete->imagen)){
                 $imagenesDelete->delete();
             }

         }


         $muestras->delete();


         return back()
             ->with('Delete-registro', 'ok');



     }







}
