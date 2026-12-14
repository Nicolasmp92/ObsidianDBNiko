<?php

namespace App\Http\Controllers\Cerezas\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Recepciones\CerezasRecepcion;
use App\Models\Cerezas\Recepciones\CerezasRecepcionBrix;
use App\Models\Cerezas\Recepciones\CerezasRecepcionCalibre;
use App\Models\Cerezas\Recepciones\CerezasRecepcionColor;
use App\Models\Cerezas\Recepciones\CerezasRecepcionFirmeza;
use App\Models\Cerezas\Recepciones\CerezasRecepcionImagen;
use App\Models\Cerezas\Recepciones\CerezasRecepcionMuestra;
use App\Models\Cerezas\Recepciones\CerezasRecepcionTemperatura;
use App\Models\Data\Inspector;
use App\Models\Data\Planta;
use App\Models\Especies\Calibre;
use App\Models\Especies\Color;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraCalibreEspecie;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Exportadoras\ExportadoraEspecie;
use App\Models\Productores\Productor;
use App\Models\Productores\ProductorCampo;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;




class CerezasRecepcionController extends Controller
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
        $especies            = Especie::find(1);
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


        $recepciones   = CerezasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', $exportadoras->id)
            ->Productores($RequestProductores)
            ->CSG($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(10);





       return view('Cerezas.Recepciones.IndexMonfrut')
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


        $exportadoras        = Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();
        $productores         = Productor::where('exportadora_id', '!=', 1)->where('estado', 'Activo')->get();
        $especies            = Especie::find(1);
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


        $recepciones   = CerezasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])
            ->where('exportadora_id', '!=', 1)
            ->Productores($RequestProductores)
            ->Csg($RequestCSG)
            ->Variedad($RequestVariedades)
            ->Lotes($RequestLotes)
            ->Guias($RequestGuias)
            ->orderBy('id', 'Desc')
            ->paginate(10);





       return view('Cerezas.Recepciones.IndexClientes')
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
            $recepcionExist       = CerezasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->count();
        } else {
            $recepcionExist       = 0;
        }


        if($recepcionExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $recepciones = new CerezasRecepcion();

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
            $recepciones->totes                      = $request->totes;
            $recepciones->sdp                        = $request->sdp;
            $recepciones->planta                     = $request->planta;
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->segregacion                = $productores->nota_segregacion;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->estado_email               = '';
            $recepciones->estado                     = 'Activo';
            $recepciones->save();


            $recepcionFind = CerezasRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->save();



            //Guardar Muestra
            $LastNum      = CerezasRecepcionMuestra::where('temporada', $temporada->temporada)->where('recepcion_id', $recepciones->id)->latest()->first();

            if($LastNum == ""){
                $Numero    = 0+1;
                $tipo      = 'MUESTRA';

            }

            else{
                $Numero    = $LastNum->numero+1;
                $tipo      = 'CONTRAMUESTRA';

            }



            $muestras = new CerezasRecepcionMuestra();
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
            $muestras->totes                      = $recepciones->totes;
            $muestras->sdp                        = $recepciones->sdp;
            $muestras->planta                     = $recepciones->planta;
            $muestras->segregacion                = $recepciones->nota_segregacion;
            $muestras->numero                     = $Numero;
            $muestras->tipo                       = $tipo;
            $muestras->recepcion_id               = $recepciones->id;
            $muestras->save();



            return redirect(url('Cerezas/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
                 ->with('Guardar-registro', 'ok');


        }







    }







    //ELIMINAR RECEPCION
    public function Delete($id)
    {

        $imagenes =  CerezasRecepcionImagen::where('recepcion_id', $id)->get();

        foreach ($imagenes as $delete) {

            $imagenesDelete = CerezasRecepcionImagen::where('id', $delete->id)->first();
             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }

         }

         $recepciones  = CerezasRecepcion::find($id);
         $recepciones->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }








     //****************************************INFORMACIÓN GENERAL************************************************ */
     //INFORMACION INFORME
     public function Info($id)
     {

         $recepciones     = CerezasRecepcion::find($id);
         $muestras        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
         $especies        = Especie::find(1);
         $variedades      = Variedad::orderBy('nombre')->where('especie_id', $especies->id)->get();




        $productores      = Productor::where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $csgList          = ProductorCampo::orderBy('nombre')->where('exportadora_id', $recepciones->exportadora_id)->where('estado', 'Activo')->get();
        $exportadoras     = Exportadora::where('id', '!=', 1)->where('estado', 'Activo')->get();

        $inspectores      = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies         = Especie::find(1);
        $variedades       = Variedad::orderBy('nombre')->where('estado', 'Activo')->get();




         return view('Cerezas.Recepciones.Informacion')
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
        $recepciones        = CerezasRecepcion::find($id);
        $exportadoras       = Exportadora::find($request->exportadora_id);
        $productores        = Productor::find($request->productor_id);
        $campos             = ProductorCampo::find($request->campo_id);
        $especies           = Especie::find($request->especie_id);
        $variedades         = Variedad::find($request->variedad_id);


        //Códigos
        $CodEspecie           = Str::of($especies->nombre)->substr(0, 1);
        $CodVariedad          = Str::of($variedades->nombre)->substr(0, 1);

        if($request->lote != ""){
            $recepcionExist       = CerezasRecepcion::whereBetween('fecha_recepcion', [$fromDate, $toDate])->where('lote', $request->lote)->where('id', '!=', $recepciones->id)->count();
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
            $recepciones->totes                      = $request->totes;
            $recepciones->sdp                        = $request->sdp;
            $recepciones->planta                     = $request->planta;
            $recepciones->cuartel                    = $request->cuartel;
            $recepciones->segregacion                = $productores->nota_segregacion;
            $recepciones->hidrocooler                = $request->hidrocooler;
            $recepciones->inspector                  = $request->inspector;
            $recepciones->estado                     = $request->estado;
            $recepciones->save();


            $recepcionFind = CerezasRecepcion::find($recepciones->id);
            $recepcionFind->codigo                     = Str::upper($CodEspecie.$CodVariedad.'R-'.$recepcionFind->id);
            $recepcionFind->save();



            //Muestra
            CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)
            ->update([
                "temporada"                    => $recepciones->temporada,
                "codigo"                       => $recepciones->codigo,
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
                "totes"                        => $recepciones->totes,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,
                "segregacion"                  => $recepciones->segregacion,
            ]);


        //Brix
        CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)
        ->update([

                "temporada"                    => $recepciones->temporada,
                "codigo"                       => $recepciones->codigo,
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
                "totes"                        => $recepciones->totes,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,
                "segregacion"                  => $recepciones->segregacion,

        ]);


        //Calibre
        CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)
        ->update([

                "temporada"                    => $recepciones->temporada,
                "codigo"                        => $recepciones->codigo,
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
                "totes"                        => $recepciones->totes,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,
                "segregacion"                  => $recepciones->segregacion,

        ]);


        //Color
        CerezasRecepcionColor::where('recepcion_id', $recepciones->id)
        ->update([

                "temporada"                    => $recepciones->temporada,
                "codigo"                       => $recepciones->codigo,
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
                "totes"                        => $recepciones->totes,
                "sdp"                          => $recepciones->sdp,
                "planta"                       => $recepciones->planta,
                "segregacion"                  => $recepciones->segregacion,

        ]);



        //Firmeza
        CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)
        ->update([

            "temporada"                    => $recepciones->temporada,
            "codigo"                       => $recepciones->codigo,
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
            "totes"                        => $recepciones->totes,
            "sdp"                          => $recepciones->sdp,
            "planta"                       => $recepciones->planta,
            "segregacion"                  => $recepciones->segregacion,

        ]);




            return back()
                ->with('Update-registro', 'ok');


        }




     }















    //****************************************MUESTRAS************************************************ */
    public function Samples($id, $muestra)
    {

        $recepciones     = CerezasRecepcion::find($id);
        $muestraFisrt    = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $muestras        = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->get();
        $imagenes        = CerezasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();
        $imagenCount     = CerezasRecepcionImagen::orderBy('id', 'asc')->where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();



        //Calibres
        $calibres                 = Calibre::where('especie_id', $recepciones->especie_id)->where('color', 'NO APLICA')->orWhere('color', 'LIGHT')->where('estado', 'Activo')->orderBy('numero_orden')->get();
        $calibresSamplesCount     = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $calibresSample           = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->orderBy('numero_orden')->get();





        //Colores
        $colores                  = Color::orderBy('numero_orden')->where('estado', 'Activo')->where('especie_id', $recepciones->especie_id)->get();
        $coloresSamplesCount      = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $coloresSample            = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->orderBy('numero_orden')->get();


        //Muestras Brix
        $brixSampleCount          = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $brixSampleGet            = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->select('brix')->get();
        $brixIncompletos          = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('brix', NULL)->count();

        $muestrasBrix    = CerezasRecepcionBrix::groupBy('color', 'recepcion_id')
                ->where('recepcion_id', $recepciones->id)
                ->where('numero', $muestraFisrt->numero)
                ->select([
                    DB::raw("AVG(`brix`) AS `avg_brix`"),
                    DB::raw("MIN(`brix`) AS `min_brix`"),
                    DB::raw("MAX(`brix`) AS `max_brix`"),
                     'color', 'recepcion_id'
                 ])
                ->get();



        //Muestras Firmezas
        $FirmezasSampleCount     = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $FirmezasIncompletos     = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('firmeza', NULL)->count();
        $muestrasFirmezas        = CerezasRecepcionFirmeza::groupBy('color', 'recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->select([
                DB::raw("AVG(`firmeza`) AS `avg_firmeza`"),
                DB::raw("MIN(`firmeza`) AS `min_firmeza`"),
                DB::raw("MAX(`firmeza`) AS `max_firmeza`"),
                'color', 'recepcion_id'
            ])
            ->get();





        //Temperaturas
        //Muestras Firmezas
        $TemperaturasSampleCount     = CerezasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->count();
        $TemperaturasIncompletos     = CerezasRecepcionTemperatura::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('temperatura', NULL)->count();
        $muestrasTemperaturas        = CerezasRecepcionTemperatura::groupBy('recepcion_id')
            ->where('recepcion_id', $recepciones->id)
            ->where('numero', $muestraFisrt->numero)
            ->select([
                DB::raw("AVG(`temperatura`) AS `avg_temperatura`"),
                DB::raw("MIN(`temperatura`) AS `min_temperatura`"),
                DB::raw("MAX(`temperatura`) AS `max_temperatura`"),
                'recepcion_id'
            ])
            ->get();



        //Lista de variedades
        $Bing          =  1;
        $Kordia        =  2;
        $Regina        =  3;
        $Skeena        =  4;
        $Lapins        =  5;
        $Santina       =  6;
        $Stella        =  7;
        $Rainier       =  8;
        $SweetHeart    =  9;
        $Schneider     =  10;
        $RoyalDawn     =  11;
        $Frisco        =  12;
        $Van           =  13;
        $Silvia        =  14;
        $Brooks        =  15;
        $SweetAriana   =  17;
        $PacificRed    =  110;


        //NOTAS DE SEGREGACION
        if($recepciones->segregacion == 'SI'){

            //****************BING******************//
            if($recepciones->variedad_id == $Bing){

                //parametros
                $firmezaVar_Bing        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('firmeza', '>', 0)->avg('firmeza');
                $cuntFirmVar_Bing       = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('firmeza', '>', 0)->count();
                $calibreVar_Bing        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Bing   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Bing           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Bing      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Bing    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Bing          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Bing)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Bing   = $CaobaOscuroVar_Bing+$NegroVar_Bing;



                //Nota - 1 PLUS
                if($firmezaVar_Bing >= 72.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Bing >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Bing >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Bing >= 0.0 && $PorcentColorVar_Bing <= 50.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }

                //Nota - 1
                if($firmezaVar_Bing >= 70.0 && $firmezaVar_Bing <= 71.9){
                    $notaSegregacion = '1';

                } else if($calibreVar_Bing >= 55.0 && $calibreVar_Bing <= 59.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Bing >= 17.0 && $BrixVar_Bing <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Bing >= 50.1 && $PorcentColorVar_Bing <= 60.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }

                //Nota - 2
                if($firmezaVar_Bing >= 68.0 && $firmezaVar_Bing <= 69.9){
                    $notaSegregacion = '2';

                } else if($calibreVar_Bing >= 45.0 && $calibreVar_Bing <= 54.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Bing >= 15.0 && $BrixVar_Bing <= 16.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Bing >= 60.1 && $PorcentColorVar_Bing <= 85.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }

                //Nota - 3
                if($firmezaVar_Bing >= 65.0 && $firmezaVar_Bing <= 67.9){
                    $notaSegregacion = '3';

                } else if($countcalibreVar_Bing > 0 && $calibreVar_Bing >= 0.0 && $calibreVar_Bing <= 44.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Bing >= 14.0 && $BrixVar_Bing <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Bing >= 85.01 && $PorcentColorVar_Bing <= 90.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';
                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4
                if($cuntFirmVar_Bing > 0 && $firmezaVar_Bing >= 0.0 && $firmezaVar_Bing <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Bing > 0 && $BrixVar_Bing >= 0.0 && $BrixVar_Bing <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Bing >= 90.01 && $PorcentColorVar_Bing <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }


                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();

            }



            //****************KORDIA******************//
            if($recepciones->variedad_id == $Kordia){

                //parametros
                $firmezaVar_Kordia        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Kordia      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('firmeza', '>', 0)->count();
                $calibreVar_Kordia        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Kordia   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Kordia           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Kordia      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Kordia    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Kordia          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Kordia)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Kordia   = $CaobaOscuroVar_Kordia+$NegroVar_Kordia;



                //Nota - 1 PLUS
                if($firmezaVar_Kordia >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Kordia >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Kordia >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Kordia >= 0.0 && $PorcentColorVar_Kordia <= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }

                //Nota - 1
                if($firmezaVar_Kordia >= 71.0 && $firmezaVar_Kordia <= 74.9){
                    $notaSegregacion = '1';

                } else if($calibreVar_Kordia >= 55.0 && $calibreVar_Kordia <= 59.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Kordia >= 15.5 && $BrixVar_Kordia <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Kordia >= 60.1 && $PorcentColorVar_Kordia <= 70.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }

                //Nota - 2
                if($firmezaVar_Kordia >= 68.0 && $firmezaVar_Kordia <= 70.9){
                    $notaSegregacion = '2';

                } else if($calibreVar_Kordia >= 45.0 && $calibreVar_Kordia <= 54.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Kordia >= 15.0 && $BrixVar_Kordia <= 15.4){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Kordia >= 70.01 && $PorcentColorVar_Kordia <= 80.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }


                //Nota - 3
                if($firmezaVar_Kordia >= 65.0 && $firmezaVar_Kordia <= 67.9){
                    $notaSegregacion = '3';

                } else if($countcalibreVar_Kordia > 0 && $calibreVar_Kordia >= 0.0 && $calibreVar_Kordia <= 44.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Kordia >= 14.0 && $BrixVar_Kordia <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Kordia >= 80.01 && $PorcentColorVar_Kordia <= 90.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4
                if($countFirmVar_Kordia > 0 && $firmezaVar_Kordia >= 0.0 && $firmezaVar_Kordia <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Kordia > 0 && $BrixVar_Kordia >= 0.0 && $BrixVar_Kordia <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Kordia >= 90.01 && $PorcentColorVar_Kordia <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }

                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();


            }



            //****************REGINA******************//
            if($recepciones->variedad_id == $Regina){

                //parametros
                $firmezaVar_Regina        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Regina      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('firmeza', '>', 0)->count();
                $calibreVar_Regina        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Regina   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Regina           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Regina      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Regina    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Regina          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Regina)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Regina   = $CaobaOscuroVar_Regina+$NegroVar_Regina;



                //Nota - 1 PLUS
                if($firmezaVar_Regina >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Regina >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Regina >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Regina >= 0.0 && $PorcentColorVar_Regina <= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }


                //Nota - 1
                if($firmezaVar_Regina >= 72.0 && $firmezaVar_Regina <= 74.9){
                    $notaSegregacion = '1';

                } else if($calibreVar_Regina >= 55.0 && $calibreVar_Regina <= 59.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Regina >= 16.0 && $BrixVar_Regina <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Regina >= 60.1 && $PorcentColorVar_Regina <= 70.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Regina >= 68.0 && $firmezaVar_Regina <= 71.9){
                    $notaSegregacion = '2';

                } else if($calibreVar_Regina >= 45.0 && $calibreVar_Regina <= 54.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Regina >= 15.5 && $BrixVar_Regina <= 15.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Regina >= 70.01 && $PorcentColorVar_Regina <= 80.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }

                //Nota - 3
                if($firmezaVar_Regina >= 65.0 && $firmezaVar_Regina <= 67.9){
                    $notaSegregacion = '3';

                } else if($countcalibreVar_Regina > 0 && $calibreVar_Regina >= 0.0 && $calibreVar_Regina <= 44.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Regina >= 15.0 && $BrixVar_Regina <= 15.4){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Regina >= 80.01 && $PorcentColorVar_Regina <= 90.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4
                if($countFirmVar_Regina > 0 && $firmezaVar_Regina >= 0.0 && $firmezaVar_Regina <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Regina > 0 && $BrixVar_Regina >= 0.0 && $BrixVar_Regina <= 14.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Regina >= 90.01 && $PorcentColorVar_Regina <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }



            //****************SKEENA******************//
            if($recepciones->variedad_id == $Skeena){

                //parametros
                $firmezaVar_Skeena        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Skeena      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('firmeza', '>', 0)->count();
                $calibreVar_Skeena        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Skeena   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Skeena           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Skeena      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Skeena    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Skeena          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Skeena)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Skeena   = $CaobaOscuroVar_Skeena+$NegroVar_Skeena;



                //Nota - 1 PLUS
                if($firmezaVar_Skeena >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Skeena >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Skeena >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Skeena >= 0.0 && $PorcentColorVar_Skeena <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }

                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Skeena >= 68.0 && $firmezaVar_Skeena <= 74.9){
                    $notaSegregacion = '2';

                } else if($countcalibreVar_Skeena > 0 && $calibreVar_Skeena >= 0.0 && $calibreVar_Skeena <= 59.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Skeena >= 15.0 && $BrixVar_Skeena <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Skeena >= 30.01 && $PorcentColorVar_Skeena <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }

                //Nota - 3
                if($firmezaVar_Skeena >= 65.0 && $firmezaVar_Skeena <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Skeena >= 14.0 && $BrixVar_Skeena <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Skeena >= 65.01 && $PorcentColorVar_Skeena <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }

                //Nota - 4
                if($countFirmVar_Skeena > 0 && $firmezaVar_Skeena >= 0.0 && $firmezaVar_Skeena <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Skeena > 0 && $BrixVar_Skeena >= 0.0 && $BrixVar_Skeena <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Skeena >= 85.01 && $PorcentColorVar_Skeena <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }


                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();


            }




            //****************LAPINS******************//
            if($recepciones->variedad_id == $Lapins){

                //parametros
                $firmezaVar_Lapins        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Lapins      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('firmeza', '>', 0)->count();
                $calibreVar_Lapins        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Lapins   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Lapins           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Lapins      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Lapins    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Lapins          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Lapins)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Lapins   = $CaobaOscuroVar_Lapins+$NegroVar_Lapins;



                //Nota - 1 PLUS
                if($firmezaVar_Lapins >= 72.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Lapins >= 50.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Lapins >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Lapins >= 0.0 && $PorcentColorVar_Lapins <= 38.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }

                //Nota - 1
                if($firmezaVar_Lapins >= 70.0 && $firmezaVar_Lapins <= 71.9){
                    $notaSegregacion = '1';

                } else if($calibreVar_Lapins >= 45.0 && $calibreVar_Lapins <= 49.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Lapins >= 17.0 && $BrixVar_Lapins <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Lapins >= 38.01 && $PorcentColorVar_Lapins <= 40.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Lapins >= 68.0 && $firmezaVar_Lapins <= 69.9){
                    $notaSegregacion = '2';

                } else if($countcalibreVar_Lapins > 0 && $calibreVar_Lapins >= 0.0 && $calibreVar_Lapins <= 44.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Lapins >= 15.0 && $BrixVar_Lapins <= 16.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Lapins >= 40.01 && $PorcentColorVar_Lapins <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }


                //Nota - 3
                if($firmezaVar_Lapins >= 65.0 && $firmezaVar_Lapins <= 67.9){

                    $notaSegregacion = '3';

                } else if($BrixVar_Lapins >= 14.0 && $BrixVar_Lapins <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Lapins >= 65.01 && $PorcentColorVar_Lapins <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Lapins > 0 && $firmezaVar_Lapins >= 0.0 && $firmezaVar_Lapins <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Lapins > 0 && $BrixVar_Lapins >= 0.0 && $BrixVar_Lapins <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Lapins >= 85.01 && $PorcentColorVar_Lapins <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }




            //****************SANTINA******************//

            if($recepciones->variedad_id == $Santina){

                //parametros
                $firmezaVar_Santina        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Santina      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('firmeza', '>', 0)->count();
                $calibreVar_Santina        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Santina   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Santina           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Santina      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Santina    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Santina          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Santina)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Santina   = $CaobaOscuroVar_Santina+$NegroVar_Santina;



                //Nota - 1 PLUS
                if($firmezaVar_Santina >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Santina >= 17.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Santina >= 0.0 && $PorcentColorVar_Santina <= 38.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }


                //Nota - 1
                if($firmezaVar_Santina >= 70.0 && $firmezaVar_Santina <= 74.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Santina >= 16.0 && $BrixVar_Santina <= 16.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Santina >= 38.01 && $PorcentColorVar_Santina <= 40.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Santina >= 68.0 && $firmezaVar_Santina <= 69.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Santina >= 15.0 && $BrixVar_Santina <= 15.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Santina >= 40.01 && $PorcentColorVar_Santina <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Santina >= 65.0 && $firmezaVar_Santina <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Santina >= 14.0 && $BrixVar_Santina <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Santina >= 65.01 && $PorcentColorVar_Santina <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Santina > 0 && $firmezaVar_Santina >= 0.0 && $firmezaVar_Santina <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Santina > 0 && $BrixVar_Santina >= 0.0 && $BrixVar_Santina <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Santina >= 85.01 && $PorcentColorVar_Santina <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }




            //****************STELLA******************//

            if($recepciones->variedad_id == $Stella){

                //parametros
                $firmezaVar_Stella        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Stella      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('firmeza', '>', 0)->count();
                $calibreVar_Stella        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Stella   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Stella           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Stella      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Stella    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Stella          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Stella)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Stella   = $CaobaOscuroVar_Stella+$NegroVar_Stella;



                //Nota - 1 PLUS
                if($firmezaVar_Stella >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Stella >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Stella >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Stella >= 0.0 && $PorcentColorVar_Stella <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Stella >= 68.0 && $firmezaVar_Stella <= 74.9){
                    $notaSegregacion = '2';

                } else if($countcalibreVar_Stella > 0 && $calibreVar_Stella >= 0.0 && $calibreVar_Stella <= 59.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Stella >= 15.0 && $BrixVar_Stella <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Stella >= 30.01 && $PorcentColorVar_Stella <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Stella >= 65.0 && $firmezaVar_Stella <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Stella >= 14.0 && $BrixVar_Stella <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Stella >= 65.01 && $PorcentColorVar_Stella <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4
                if($countFirmVar_Stella > 0 && $firmezaVar_Stella >= 0.0 && $firmezaVar_Stella <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Stella > 0 && $BrixVar_Stella >= 0.0 && $BrixVar_Stella <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Stella >= 85.01 && $PorcentColorVar_Stella <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************RAINIER******************//

            if($recepciones->variedad_id == $Rainier){

                //parametros
                $firmezaVar_Rainier        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Rainier      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('firmeza', '>', 0)->count();
                $calibreVar_Rainier        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Rainier   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Rainier           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Rainier      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Rainier    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Rainier          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Rainier)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Rainier   = $CaobaOscuroVar_Rainier+$NegroVar_Rainier;


                //Nota - 1 PLUS
                if($firmezaVar_Rainier >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Rainier >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Rainier >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Rainier >= 68.0 && $firmezaVar_Rainier <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Rainier >= 15.0 && $BrixVar_Rainier <= 17.9){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }


                //Nota - 3
                if($firmezaVar_Rainier >= 65.0 && $firmezaVar_Rainier <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Rainier >= 14.0 && $BrixVar_Rainier <= 14.9){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }


                //Nota - 4

                if($countFirmVar_Rainier > 0 && $firmezaVar_Rainier >= 0.0 && $firmezaVar_Rainier <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Rainier > 0 && $BrixVar_Rainier >= 0.0 && $BrixVar_Rainier <= 13.9){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }


                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************SWEETHEART******************//

            if($recepciones->variedad_id == $SweetHeart){

                //parametros
                $firmezaVar_SweetHeart        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_SweetHeart      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('firmeza', '>', 0)->count();
                $calibreVar_SweetHeart        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_SweetHeart   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_SweetHeart           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_SweetHeart      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_SweetHeart    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_SweetHeart          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetHeart)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_SweetHeart   = $CaobaOscuroVar_SweetHeart+$NegroVar_SweetHeart;



                //Nota - 1 PLUS
                if($firmezaVar_SweetHeart >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_SweetHeart >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_SweetHeart >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_SweetHeart >= 0.0 && $PorcentColorVar_SweetHeart <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_SweetHeart >= 68.0 && $firmezaVar_SweetHeart <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_SweetHeart >= 15.0 && $BrixVar_SweetHeart <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_SweetHeart >= 30.01 && $PorcentColorVar_SweetHeart <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_SweetHeart >= 65.0 && $firmezaVar_SweetHeart <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_SweetHeart >= 14.0 && $BrixVar_SweetHeart <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_SweetHeart >= 65.01 && $PorcentColorVar_SweetHeart <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_SweetHeart > 0 && $firmezaVar_SweetHeart >= 0.0 && $firmezaVar_SweetHeart <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_SweetHeart > 0 && $BrixVar_SweetHeart >= 0.0 && $BrixVar_SweetHeart <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_SweetHeart >= 85.01 && $PorcentColorVar_SweetHeart <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************SCHNEIDER******************//

            if($recepciones->variedad_id == $Schneider){

                //parametros
                $firmezaVar_Schneider        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Schneider      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('firmeza', '>', 0)->count();
                $calibreVar_Schneider        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Schneider   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Schneider           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Schneider      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Schneider    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Schneider          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Schneider)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Schneider   = $CaobaOscuroVar_Schneider+$NegroVar_Schneider;



                //Nota - 1 PLUS
                if($firmezaVar_Schneider >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Schneider >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Schneider >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Schneider >= 0.0 && $PorcentColorVar_Schneider <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_Schneider >= 68.0 && $firmezaVar_Schneider <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Schneider >= 15.5 && $BrixVar_Schneider <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Schneider >= 30.01 && $PorcentColorVar_Schneider <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }


                //Nota - 3
                if($firmezaVar_Schneider >= 65.0 && $firmezaVar_Schneider <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Schneider >= 14.0 && $BrixVar_Schneider <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Schneider >= 65.01 && $PorcentColorVar_Schneider <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Schneider > 0 && $firmezaVar_Schneider >= 0.0 && $firmezaVar_Schneider <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Schneider > 0 && $BrixVar_Schneider >= 0.0 && $BrixVar_Schneider <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Schneider >= 85.01 && $PorcentColorVar_Schneider <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************ROYAL DAWN******************//
            if($recepciones->variedad_id == $RoyalDawn){

                //parametros
                $firmezaVar_RoyalDawn        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_RoyalDawn      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('firmeza', '>', 0)->count();
                $calibreVar_RoyalDawn        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_RoyalDawn   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_RoyalDawn           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_RoyalDawn      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_RoyalDawn    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_RoyalDawn          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $RoyalDawn)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_RoyalDawn   = $CaobaOscuroVar_RoyalDawn+$NegroVar_RoyalDawn;



                //Nota - 1 PLUS
                if($firmezaVar_RoyalDawn >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_RoyalDawn >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_RoyalDawn >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_RoyalDawn >= 0.0 && $PorcentColorVar_RoyalDawn <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';
                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_RoyalDawn >= 68.0 && $firmezaVar_RoyalDawn <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_RoyalDawn >= 15.5 && $BrixVar_RoyalDawn <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_RoyalDawn >= 30.01 && $PorcentColorVar_RoyalDawn <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_RoyalDawn >= 65.0 && $firmezaVar_RoyalDawn <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_RoyalDawn >= 14.0 && $BrixVar_RoyalDawn <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_RoyalDawn >= 65.01 && $PorcentColorVar_RoyalDawn <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_RoyalDawn > 0 && $firmezaVar_RoyalDawn >= 0.0 && $firmezaVar_RoyalDawn <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_RoyalDawn > 0 && $BrixVar_RoyalDawn >= 0.0 && $BrixVar_RoyalDawn <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_RoyalDawn >= 85.01 && $PorcentColorVar_RoyalDawn <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************FRISCO******************//
            if($recepciones->variedad_id == $Frisco){

                //parametros
                $firmezaVar_Frisco        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Frisco      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('firmeza', '>', 0)->count();
                $calibreVar_Frisco        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Frisco   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Frisco           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Frisco      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Frisco    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Frisco          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Frisco)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Frisco   = $CaobaOscuroVar_Frisco+$NegroVar_Frisco;



                //Nota - 1 PLUS
                if($firmezaVar_Frisco >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Frisco >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Frisco >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Frisco >= 0.0 && $PorcentColorVar_Frisco <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }


                //Nota - 2
                if($firmezaVar_Frisco >= 68.0 && $firmezaVar_Frisco <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Frisco >= 15.0 && $BrixVar_Frisco <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Frisco >= 30.01 && $PorcentColorVar_Frisco <= 64.9){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Frisco >= 65.0 && $firmezaVar_Frisco <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Frisco >= 14.0 && $BrixVar_Frisco <= 14.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Frisco >= 65.0 && $PorcentColorVar_Frisco <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Frisco > 0 && $firmezaVar_Frisco >= 0.0 && $firmezaVar_Frisco <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Frisco > 0 && $BrixVar_Frisco >= 0.0 && $BrixVar_Frisco <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Frisco >= 85.01 && $PorcentColorVar_Frisco <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************VAN******************//
            if($recepciones->variedad_id == $Van){

                //parametros
                $firmezaVar_Van        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Van      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('firmeza', '>', 0)->count();
                $calibreVar_Van        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Van   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Van           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Van      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Van    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Van          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Van)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Van   = $CaobaOscuroVar_Van+$NegroVar_Van;



                //Nota - 1 PLUS
                if($firmezaVar_Van >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Van >= 55.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Van >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Van >= 0.0 && $PorcentColorVar_Van <= 40.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($PorcentColorVar_Van >= 40.1 && $PorcentColorVar_Van <= 50.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota  2
                if($firmezaVar_Van >= 68.0 && $firmezaVar_Van <= 74.9){
                    $notaSegregacion = '2';

                } else if($calibreVar_Van >= 40.0 && $calibreVar_Van <= 54.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Van >= 16.0 && $BrixVar_Van <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Van >= 50.01 && $PorcentColorVar_Van <= 60.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Van >= 65.0 && $firmezaVar_Van <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Van >= 15.0 && $BrixVar_Van <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Van >= 60.01 && $PorcentColorVar_Van <= 70.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Van > 0 && $firmezaVar_Van >= 0.0 && $firmezaVar_Van <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Van > 0 && $BrixVar_Van >= 0.0 && $BrixVar_Van <= 14.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Van >= 70.01 && $PorcentColorVar_Van <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************SILVIA******************//
            if($recepciones->variedad_id == $Silvia){

                //parametros
                $firmezaVar_Silvia        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Silvia      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('firmeza', '>', 0)->count();
                $calibreVar_Silvia        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Silvia   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Silvia           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Silvia      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Silvia    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Silvia          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Silvia)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Silvia   = $CaobaOscuroVar_Silvia+$NegroVar_Silvia;



                //Nota - 1 PLUS
                if($firmezaVar_Silvia >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Silvia >= 45.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Silvia >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Silvia >= 0.0 && $PorcentColorVar_Silvia <= 40.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }


                //Nota - 1
                if($firmezaVar_Silvia >= 72.0 && $firmezaVar_Silvia <= 74.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Silvia >= 17.0 && $BrixVar_Silvia <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Silvia >= 40.1 && $PorcentColorVar_Silvia <= 60.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_Silvia >= 68.0 && $firmezaVar_Silvia <= 71.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Silvia >= 16.0 && $BrixVar_Silvia <= 16.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Silvia >= 60.01 && $PorcentColorVar_Silvia <= 70.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Silvia >= 65.0 && $firmezaVar_Silvia <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Silvia >= 15.0 && $BrixVar_Silvia <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Silvia >= 70.01 && $PorcentColorVar_Silvia <= 80.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Silvia > 0 && $firmezaVar_Silvia >= 0.0 && $firmezaVar_Silvia <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Silvia > 0 && $BrixVar_Silvia >= 0.0 && $BrixVar_Silvia <= 14.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Silvia >= 80.01 && $PorcentColorVar_Silvia <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }





            //****************BROOKS******************//
            if($recepciones->variedad_id == $Brooks){

                //parametros
                $firmezaVar_Brooks        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_Brooks      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('firmeza', '>', 0)->count();
                $calibreVar_Brooks        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_Brooks   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_Brooks           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_Brooks      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_Brooks    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_Brooks          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $Brooks)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_Brooks   = $CaobaOscuroVar_Brooks+$NegroVar_Brooks;



                //Nota - 1 PLUS
                if($firmezaVar_Brooks >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_Brooks >= 45.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_Brooks >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_Brooks >= 0.0 && $PorcentColorVar_Brooks <= 40.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($firmezaVar_Brooks >= 72.0 && $firmezaVar_Brooks <= 74.9){
                    $notaSegregacion = '1';

                } else if($BrixVar_Brooks >= 17.0 && $BrixVar_Brooks <= 17.9){
                    $notaSegregacion = '1';

                } else if($PorcentColorVar_Brooks >= 40.01 && $PorcentColorVar_Brooks <= 60.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_Brooks >= 68.0 && $firmezaVar_Brooks <= 71.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_Brooks >= 16.0 && $BrixVar_Brooks <= 16.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_Brooks >= 60.01 && $PorcentColorVar_Brooks <= 70.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_Brooks >= 65.0 && $firmezaVar_Brooks <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_Brooks >= 15.0 && $BrixVar_Brooks <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_Brooks >= 70.01 && $PorcentColorVar_Brooks <= 80.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_Brooks > 0 && $firmezaVar_Brooks >= 0.0 && $firmezaVar_Brooks <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_Brooks > 0 && $BrixVar_Brooks >= 0.0 && $BrixVar_Brooks <= 14.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_Brooks >= 80.01 && $PorcentColorVar_Brooks <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';


                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }


            //****************SWEET ARIANA******************//
            if($recepciones->variedad_id == $SweetAriana){

                //parametros
                $firmezaVar_SweetAriana        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_SweetAriana      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('firmeza', '>', 0)->count();
                $calibreVar_SweetAriana        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_SweetAriana   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_SweetAriana           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_SweetAriana      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_SweetAriana    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_SweetAriana          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $SweetAriana)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_SweetAriana   = $CaobaOscuroVar_SweetAriana+$NegroVar_SweetAriana;



                //Nota - 1 PLUS
                if($firmezaVar_SweetAriana >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_SweetAriana >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_SweetAriana >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_SweetAriana >= 0.0 && $PorcentColorVar_SweetAriana <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';
                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_SweetAriana >= 68.0 && $firmezaVar_SweetAriana <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_SweetAriana >= 15.5 && $BrixVar_SweetAriana <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_SweetAriana >= 30.01 && $PorcentColorVar_SweetAriana <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_SweetAriana >= 65.0 && $firmezaVar_SweetAriana <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_SweetAriana >= 14.0 && $BrixVar_SweetAriana <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_SweetAriana >= 65.01 && $PorcentColorVar_SweetAriana <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_SweetAriana > 0 && $firmezaVar_SweetAriana >= 0.0 && $firmezaVar_SweetAriana <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_SweetAriana > 0 && $BrixVar_SweetAriana >= 0.0 && $BrixVar_SweetAriana <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_SweetAriana >= 85.01 && $PorcentColorVar_SweetAriana <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }



            //****************PACIFIC RED******************//
            if($recepciones->variedad_id == $PacificRed){

                //parametros
                $firmezaVar_PacificRed        = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('firmeza', '>', 0)->avg('firmeza');
                $countFirmVar_PacificRed      = CerezasRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('firmeza', '>', 0)->count();
                $calibreVar_PacificRed        = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('rango_min', '>=', '26.0')->sum('porcentaje');
                $countcalibreVar_PacificRed   = CerezasRecepcionCalibre::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('rango_min', '>=', '26.0')->count();
                $BrixVar_PacificRed           = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('brix', '>', 0)->avg('brix');
                $countBrixVar_PacificRed      = CerezasRecepcionBrix::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('brix', '>', 0)->count();
                $CaobaOscuroVar_PacificRed    = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('color', 'CAOBA OSCURO')->sum('porcentaje');
                $NegroVar_PacificRed          = CerezasRecepcionColor::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->where('variedad_id', $PacificRed)->where('color', 'NEGRO')->sum('porcentaje');
                $PorcentColorVar_PacificRed   = $CaobaOscuroVar_PacificRed+$NegroVar_PacificRed;



                //Nota - 1 PLUS
                if($firmezaVar_PacificRed >= 75.0){
                    $notaSegregacion = '1 PLUS';

                } else if($calibreVar_PacificRed >= 60.0){
                    $notaSegregacion = '1 PLUS';

                } else if($BrixVar_PacificRed >= 18.0){
                    $notaSegregacion = '1 PLUS';

                } else if($PorcentColorVar_PacificRed >= 0.0 && $PorcentColorVar_PacificRed <= 30.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->partiduras_porcent >= 0.0 && $muestraFisrt->partiduras_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->pudricion_porcent >= 0.0 && $muestraFisrt->pudricion_porcent <= 2.0){
                    $notaSegregacion = '1 PLUS';

                } else if($muestraFisrt->blandos_porcent >= 0.0 && $muestraFisrt->blandos_porcent <= 10.0){
                    $notaSegregacion = '1 PLUS';

                }



                //Nota - 1
                if($muestraFisrt->partiduras_porcent >= 10.01 && $muestraFisrt->partiduras_porcent <= 12.0){
                    $notaSegregacion = '1';

                } else if($muestraFisrt->pudricion_porcent >= 2.01 && $muestraFisrt->pudricion_porcent <= 3.0){
                    $notaSegregacion = '1';
                } else if($muestraFisrt->blandos_porcent >= 10.01 && $muestraFisrt->blandos_porcent <= 12.0){
                    $notaSegregacion = '1';

                }



                //Nota - 2
                if($firmezaVar_PacificRed >= 68.0 && $firmezaVar_PacificRed <= 74.9){
                    $notaSegregacion = '2';

                } else if($BrixVar_PacificRed >= 15.5 && $BrixVar_PacificRed <= 17.9){
                    $notaSegregacion = '2';

                } else if($PorcentColorVar_PacificRed >= 30.01 && $PorcentColorVar_PacificRed <= 65.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->partiduras_porcent >= 12.01 && $muestraFisrt->partiduras_porcent <= 20.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->pudricion_porcent >= 3.01 && $muestraFisrt->pudricion_porcent <= 5.0){
                    $notaSegregacion = '2';

                } else if($muestraFisrt->blandos_porcent >= 12.01 && $muestraFisrt->blandos_porcent <= 15.0){
                    $notaSegregacion = '2';

                }



                //Nota - 3
                if($firmezaVar_PacificRed >= 65.0 && $firmezaVar_PacificRed <= 67.9){
                    $notaSegregacion = '3';

                } else if($BrixVar_PacificRed >= 14.0 && $BrixVar_PacificRed <= 15.9){
                    $notaSegregacion = '3';

                } else if($PorcentColorVar_PacificRed >= 65.01 && $PorcentColorVar_PacificRed <= 85.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->partiduras_porcent >= 20.01 && $muestraFisrt->partiduras_porcent <= 25.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->pudricion_porcent >= 5.01 && $muestraFisrt->pudricion_porcent <= 6.0){
                    $notaSegregacion = '3';

                } else if($muestraFisrt->blandos_porcent >= 15.01 && $muestraFisrt->blandos_porcent <= 16.0){
                    $notaSegregacion = '3';

                }



                //Nota - 4
                if($countFirmVar_PacificRed > 0 && $firmezaVar_PacificRed >= 0.0 && $firmezaVar_PacificRed <= 64.9){
                    $notaSegregacion = '4';

                } else if($countBrixVar_PacificRed > 0 && $BrixVar_PacificRed >= 0.0 && $BrixVar_PacificRed <= 13.9){
                    $notaSegregacion = '4';

                } else if($PorcentColorVar_PacificRed >= 85.01 && $PorcentColorVar_PacificRed <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->partiduras_porcent >= 25.01 && $muestraFisrt->partiduras_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->pudricion_porcent >= 6.01 && $muestraFisrt->pudricion_porcent <= 100){
                    $notaSegregacion = '4';

                } else if($muestraFisrt->blandos_porcent >= 16.01 && $muestraFisrt->blandos_porcent <= 100){
                    $notaSegregacion = '4';

                }



                //Guardar Nota en Muestra
                $muestraFisrt->nota_segregacion   = $notaSegregacion;
                $muestraFisrt->save();



            }




        } else {

            //Guardar Nota en Muestra
            $muestraFisrt->nota_segregacion   = 'NO APLICA';
            $muestraFisrt->save();

            $notaSegregacion = NULL;

        }



        return view('Cerezas.Recepciones.Muestra')
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('muestras', $muestras)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('calibres', $calibres)
            ->with('calibresSamplesCount', $calibresSamplesCount)
            ->with('calibresSample', $calibresSample)
            ->with('colores', $colores)
            ->with('coloresSamplesCount', $coloresSamplesCount)
            ->with('coloresSample', $coloresSample)
            //BRIX
            ->with('brixSampleCount', $brixSampleCount)
            ->with('muestrasBrix', $muestrasBrix)
            ->with('brixIncompletos', $brixIncompletos)
            //FIRMEZAS
            ->with('FirmezasSampleCount', $FirmezasSampleCount)
            ->with('muestrasFirmezas', $muestrasFirmezas)
            ->with('FirmezasIncompletos', $FirmezasIncompletos)
            //TEMPERATURAS
            ->with('TemperaturasSampleCount', $TemperaturasSampleCount)
            ->with('muestrasTemperaturas', $muestrasTemperaturas)
            ->with('TemperaturasIncompletos', $TemperaturasIncompletos)
            //Nota Segregación
            ->with('notaSegregacion', $notaSegregacion);



    }








     //UPDATE MUESTRAS
     public function SamplesUpdate(Request $request, $id)
     {



         $recepciones          = CerezasRecepcion::find($id);
         $muestraFisrt         = CerezasRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->numero_muestra)->first();
         $muestra              = $muestraFisrt->numero;

         $muestraFisrt->peso_muestra                                 = $request->peso_muestra;


         //CALIDAD
         $muestraFisrt->falta_color                                  = $request->falta_color;
         $muestraFisrt->falta_color_porcent                          = $request->falta_color_porcent;
         $muestraFisrt->deformes                                     = $request->deformes;
         $muestraFisrt->deformes_porcent                             = $request->deformes_porcent;
         $muestraFisrt->frutos_dobles                                = $request->frutos_dobles;
         $muestraFisrt->frutos_dobles_porcent                        = $request->frutos_dobles_porcent;
         $muestraFisrt->golpe_sol                                    = $request->golpe_sol;
         $muestraFisrt->golpe_sol_porcent                            = $request->golpe_sol_porcent;
         $muestraFisrt->manchas                                      = $request->manchas;
         $muestraFisrt->manchas_porcent                              = $request->manchas_porcent;
         $muestraFisrt->precalibre                                   = $request->precalibre;
         $muestraFisrt->precalibre_porcent                           = $request->precalibre_porcent;
         $muestraFisrt->russet                                       = $request->russet;
         $muestraFisrt->russet_porcent                               = $request->russet_porcent;
         $muestraFisrt->sutura_completa                              = $request->sutura_completa;
         $muestraFisrt->sutura_completa_porcent                      = $request->sutura_completa_porcent;
         $muestraFisrt->otros_calidad                                = $request->otros_calidad;
         $muestraFisrt->otros_calidad_porcent                        = $request->otros_calidad_porcent;
         $muestraFisrt->sum_calidad                                  = $request->sum_calidad;
         $muestraFisrt->sum_calidad_porcent                          = $request->sum_calidad_porcent;


         //CONDICION
         $muestraFisrt->ausencia_pedicelo                            = $request->ausencia_pedicelo;
         $muestraFisrt->ausencia_pedicelo_porcent                    = $request->ausencia_pedicelo_porcent;
         $muestraFisrt->chanchito_blanco                             = $request->chanchito_blanco;
         $muestraFisrt->chanchito_blanco_porcent                     = $request->chanchito_blanco_porcent;
         $muestraFisrt->dano_insecto                                 = $request->dano_insecto;
         $muestraFisrt->dano_insecto_porcent                         = $request->dano_insecto_porcent;
         $muestraFisrt->dano_pajaro                                  = $request->dano_pajaro;
         $muestraFisrt->dano_pajaro_porcent                          = $request->dano_pajaro_porcent;
         $muestraFisrt->dano_polilla                                 = $request->dano_polilla;
         $muestraFisrt->dano_polilla_porcent                         = $request->dano_polilla_porcent;
         $muestraFisrt->dano_tijereta                                = $request->dano_tijereta;
         $muestraFisrt->dano_tijereta_porcent                        = $request->dano_tijereta_porcent;
         $muestraFisrt->dano_trips                                   = $request->dano_trips;
         $muestraFisrt->dano_trips_porcent                           = $request->dano_trips_porcent;
         $muestraFisrt->dano_drosophila                              = $request->dano_drosophila;
         $muestraFisrt->dano_drosophila_porcent                      = $request->dano_drosophila_porcent;
         $muestraFisrt->deshidratacion                               = $request->deshidratacion;
         $muestraFisrt->deshidratacion_porcent                       = $request->deshidratacion_porcent;
         $muestraFisrt->deshidratacion_pedicelo                      = $request->deshidratacion_pedicelo;
         $muestraFisrt->deshidratacion_pedicelo_porcent              = $request->deshidratacion_pedicelo_porcent;
         $muestraFisrt->escama                                       = $request->escama;
         $muestraFisrt->escama_porcent                               = $request->escama_porcent;
         $muestraFisrt->blandos                                      = $request->blandos;
         $muestraFisrt->blandos_porcent                              = $request->blandos_porcent;
         $muestraFisrt->heridas                                      = $request->heridas;
         $muestraFisrt->heridas_porcent                              = $request->heridas_porcent;
         $muestraFisrt->herida_cicatrizada                           = $request->herida_cicatrizada;
         $muestraFisrt->herida_cicatrizada_porcent                   = $request->herida_cicatrizada_porcent;
         $muestraFisrt->machucon                                     = $request->machucon;
         $muestraFisrt->machucon_porcent                             = $request->machucon_porcent;
         $muestraFisrt->partiduras                                   = $request->partiduras;
         $muestraFisrt->partiduras_porcent                           = $request->partiduras_porcent;
         $muestraFisrt->piel_lagarto                                 = $request->piel_lagarto;
         $muestraFisrt->piel_lagarto_porcent                         = $request->piel_lagarto_porcent;
         $muestraFisrt->pitting                                      = $request->pitting;
         $muestraFisrt->pitting_porcent                              = $request->pitting_porcent;
         $muestraFisrt->pudricion                                    = $request->pudricion;
         $muestraFisrt->pudricion_porcent                            = $request->pudricion_porcent;
         $muestraFisrt->residuos                                     = $request->residuos;
         $muestraFisrt->residuos_porcent                             = $request->residuos_porcent;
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



         $recepciones         = CerezasRecepcion::find($id);


          //Guardar Muestra
         $LastNum      = CerezasRecepcionMuestra::where('temporada', $temporada->temporada)->where('recepcion_id', $recepciones->id)->latest()->first();
         if($LastNum == ""){
           $Numero    = 0+1;
           $tipo      = 'MUESTRA';
         }
         else{
           $Numero    = $LastNum->numero+1;
           $tipo      = 'CONTRAMUESTRA';
         }


        $muestras = new CerezasRecepcionMuestra();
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
        $muestras->totes                      = $recepciones->totes;
        $muestras->sdp                        = $recepciones->sdp;
        $muestras->planta                     = $recepciones->planta;
        $muestras->segregacion                = $recepciones->segregacion;
        $muestras->numero                     = $Numero;
        $muestras->tipo                       = $tipo;
        $muestras->recepcion_id               = $recepciones->id;
        $muestras->save();


         return redirect(url('Cerezas/Recepciones/Muestra', ['id' => $recepciones->id, 'muestra' => $Numero ]))
             ->with('New-muestra', 'ok');

     }







     //ELIMINAR MUESTRA INFORME
     public function SamplesDelete($id)
     {


         $muestras         =  CerezasRecepcionMuestra::find($id);
         $imagenes         =  CerezasRecepcionImagen::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $calibres         =  CerezasRecepcionCalibre::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $colores          =  CerezasRecepcionColor::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $solidos          =  CerezasRecepcionBrix::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $temperaturas     =  CerezasRecepcionTemperatura::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();
         $firmezas         =  CerezasRecepcionFirmeza::where('recepcion_id', $muestras->recepcion_id)->where('numero', $muestras->numero)->get();


         foreach ($calibres as $cal) {

             $calibresDelete = CerezasRecepcionCalibre::where('id', $cal->id)->where('numero', $muestras->numero)->first();
             $calibresDelete->delete();

         }

         foreach ($colores as $color) {

             $coloresDelete = CerezasRecepcionColor::where('id', $color->id)->where('numero', $muestras->numero)->first();
             $coloresDelete->delete();

         }

         foreach ($solidos as $brix) {

             $solidosDelete = CerezasRecepcionBrix::where('id', $brix->id)->where('numero', $muestras->numero)->first();
             $solidosDelete->delete();

         }


         foreach ($temperaturas as $temp) {

             $temperaturasDelete = CerezasRecepcionTemperatura::where('id', $temp->id)->where('numero', $muestras->numero)->first();
             $temperaturasDelete->delete();

         }

         foreach ($firmezas as $firm) {

             $firmezasDelete = CerezasRecepcionFirmeza::where('id', $firm->id)->where('numero', $muestras->numero)->first();
             $firmezasDelete->delete();

         }




         foreach ($imagenes as $delete) {

             $imagenesDelete = CerezasRecepcionImagen::where('id', $delete->id)->where('numero', $muestras->numero)->first();

             if(Storage::delete($imagenesDelete->imagen)){
                 $imagenesDelete->delete();
             }

         }


         $muestras->delete();


         return back()
             ->with('Delete-registro', 'ok');



     }





























}
