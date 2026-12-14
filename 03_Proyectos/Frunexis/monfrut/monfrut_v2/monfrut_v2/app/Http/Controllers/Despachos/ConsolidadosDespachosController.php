<?php

namespace App\Http\Controllers\Despachos;

use App\Http\Controllers\Controller;
use App\Models\Data\Inspector;
use App\Models\Data\Mercado;
use App\Models\Data\Nave;
use App\Models\Data\Naviera;
use App\Models\Data\Planta;
use App\Models\Data\PuertoDestino;
use App\Models\Data\PuertoOrigen;
use App\Models\Data\Recibidor;
use App\Models\Data\Termografo;
use App\Models\Despachos\Consolidados\ConsolidadoDespacho;
use App\Models\Despachos\Consolidados\ImagenesConsolidado;
use App\Models\Despachos\Consolidados\NombreImagenDespacho;
use App\Models\Despachos\Consolidados\PlanoEstiba;
use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use App\Models\Temporadas\UsoTemporada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;






class ConsolidadosDespachosController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }




    //INDEX
    public function Index(Request $request)
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);

        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;


        $navieras        = Naviera::orderBy('nombre')->where('estado', 'Activo')->get();
        $naves           = Nave::orderBy('nombre')->where('estado', 'Activo')->get();
        $exportadoras    = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies        = Especie::orderBy('nombre')->where('estado', 'Activo')->get();
        $recibidores     = Recibidor::orderBy('nombre')->where('estado', 'Activo')->get();
        $puertosOrigen   = PuertoOrigen::orderBy('nombre')->where('estado', 'Activo')->get();
        $paisDestino     = PuertoDestino::orderBy('destino')->select('destino')->where('estado', 'Activo')->distinct('destino')->get();
        $mercados        = Mercado::orderBy('nombre')->where('estado', 'Activo')->get();
        $inspectores     = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas         = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $termografos     = Termografo::orderBy('nombre')->where('estado', 'Activo')->get();


        //Request
        $RequestNavieras               = $request->naviera;
        $RequestNaves                  = $request->nave;
        $RequestExportadoras           = $request->exportadora;
        $RequestRecibidores            = $request->recibidor;
        $RequestBooking                = $request->booking;
        $RequestContenedor             = $request->contenedor;
        $RequestGuia                   = $request->numero_guia;
        $RequestInstructivo            = $request->instructivo;







        $despachos       = ConsolidadoDespacho::whereBetween('fecha', [$fromDate, $toDate])
            ->Navieras($RequestNavieras)
            ->Naves($RequestNaves)
            ->Exportadoras($RequestExportadoras)
            ->Recibidores($RequestRecibidores)
            ->Booking($RequestBooking)
            ->orderBy('id', 'Desc')
            ->Contenedor($RequestContenedor)
            ->Guia($RequestGuia)
            ->Instructivo($RequestInstructivo)
            ->paginate(10);


            // $despachosGet =  ConsolidadoDespacho::whereBetween('fecha', [$fromDate, $toDate])->get();



            // foreach($despachosGet as $despa){

            //     $findDespacho = ConsolidadoDespacho::find($despa->id);

            //     $findDespacho->codigo    =  'CD-'.$findDespacho->id;
            //     $findDespacho->save();

            // }



            // $planoEstibaGet = PlanoEstiba::all();

            // foreach($planoEstibaGet as $planos){

            //     $findDespacho = ConsolidadoDespacho::find($planos->consolidado_id);


            //      //Datos Despacho
            //      $planos->fecha                = $findDespacho->fecha;
            //      $planos->codigo               = $findDespacho->codigo;
            //      $planos->nave                 = $findDespacho->nave;
            //      $planos->exportadora          = $findDespacho->exportadora;
            //      $planos->recibidor            = $findDespacho->recibidor;
            //      $planos->especie              = $findDespacho->especie;
            //      $planos->puerto_salida        = $findDespacho->puerto_salida;
            //      $planos->pais_destino         = $findDespacho->pais_destino;
            //      $planos->puerto_destino       = $findDespacho->puerto_destino;
            //      $planos->planta               = $findDespacho->planta;
            //      $planos->contenedor           = $findDespacho->contenedor;

            //      $planos->instructivo          = $findDespacho->instructivo;
            //      $planos->booking              = $findDespacho->booking;
            //      $planos->temperatura_seteo    = $findDespacho->temperatura_seteo;
            //      $planos->inspector            = $findDespacho->inspector;
            //      $planos->sellos_naviera       = $findDespacho->sellos_naviera;
            //      $planos->sellos_planta        = $findDespacho->sellos_planta;
            //      $planos->sellos_sag_usda      = $findDespacho->sellos_sag_usda;
            //      $planos->sellos_lavado        = $findDespacho->sellos_lavado;
            //      $planos->save();

            // }






        return view('Despachos.Consolidados.Index')
            ->with('navieras', $navieras)
            ->with('naves', $naves)
            ->with('exportadoras', $exportadoras)
            ->with('especies', $especies)
            ->with('recibidores', $recibidores)
            ->with('puertosOrigen', $puertosOrigen)
            ->with('paisDestino', $paisDestino)
            ->with('mercados', $mercados)
            ->with('inspectores', $inspectores)
            ->with('despachos', $despachos)
            ->with('plantas', $plantas)
            ->with('termografos', $termografos);

    }








    //GUARDAR
    public function Save(Request $request)
    {

         //Temporada
         $temporada          = UsoTemporada::find(1);

         $fromDate           = $temporada->fecha_inicio;
         $toDate             = $temporada->fecha_termino;


        $despachos      = new ConsolidadoDespacho();
        $despachos->fecha                     = $request->fecha;
        $despachos->nave                      = $request->nave;
        $despachos->exportadora               = $request->exportadora;
        $despachos->recibidor                 = $request->recibidor;
        $despachos->especie                   = $request->especie;
        $despachos->puerto_salida             = $request->puerto_salida;
        $despachos->pais_destino              = $request->pais_destino;
        $despachos->puerto_destino            = $request->puerto_destino;
        $despachos->planta                    = $request->planta;
        $despachos->contenedor                = Str::upper($request->contenedor);

        //Información
        $despachos->hora_inicio               = $request->hora_inicio;
        $despachos->hora_termino              = $request->hora_termino;
        $despachos->instructivo               = Str::upper($request->instructivo);
        $despachos->booking                   = Str::upper($request->booking);
        $despachos->cant_pallet               = $request->cant_pallet;
        $despachos->temperatura_seteo         = $request->temperatura_seteo;
        $despachos->tipo_termografo           = Str::upper($request->tipo_termografo);
        $despachos->tipo_termografo_2         = Str::upper($request->tipo_termografo_2);
        $despachos->inspector                 = $request->inspector;
        $despachos->save();

        $despachoFind = ConsolidadoDespacho::find($despachos->id);
        $despachoFind->codigo                    = 'CD-'.$despachoFind->id;
        $despachoFind->save();



        return redirect()->route('despachos.consolidados.edit', $despachos->id)
            ->with('Guardar-registro', 'ok');
    }









    //EDITAR
    public function Edit($id)
    {

        $despachos  = ConsolidadoDespacho::find($id);

        $navieras        = Naviera::orderBy('nombre')->where('estado', 'Activo')->get();
        $naves           = Nave::orderBy('nombre')->where('estado', 'Activo')->get();
        $exportadoras    = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $recibidores     = Recibidor::orderBy('nombre')->where('estado', 'Activo')->get();
        $especies        = Especie::orderBy('nombre')->where('estado', 'Activo')->get();
        $puertosOrigen   = PuertoOrigen::orderBy('nombre')->where('estado', 'Activo')->get();
        $paisDestino     = PuertoDestino::orderBy('destino')->select('destino')->where('estado', 'Activo')->distinct('destino')->get();
        $mercados        = Mercado::orderBy('nombre')->where('estado', 'Activo')->get();
        $inspectores     = Inspector::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas         = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $termografos     = Termografo::orderBy('nombre')->where('estado', 'Activo')->get();



        return view('Despachos.Consolidados.Editar')
            ->with('despachos', $despachos)
            ->with('navieras', $navieras)
            ->with('naves', $naves)
            ->with('exportadoras', $exportadoras)
            ->with('recibidores', $recibidores)
            ->with('especies', $especies)
            ->with('puertosOrigen', $puertosOrigen)
            ->with('paisDestino', $paisDestino)
            ->with('mercados', $mercados)
            ->with('inspectores', $inspectores)
            ->with('plantas', $plantas)
            ->with('termografos', $termografos);



    }






    //UPDATE
    public function Update(Request $request, $id)
    {

        $despachos   = ConsolidadoDespacho::find($id);

        //Descripción
        $despachos->fecha                     = $request->fecha;
        $despachos->nave                      = $request->nave;
        $despachos->exportadora               = $request->exportadora;
        $despachos->recibidor                 = $request->recibidor;
        $despachos->especie                   = $request->especie;
        $despachos->puerto_salida             = $request->puerto_salida;
        $despachos->pais_destino              = $request->pais_destino;
        $despachos->puerto_destino            = $request->puerto_destino;
        $despachos->planta                    = $request->planta;
        $despachos->contenedor                = Str::upper($request->contenedor);
        $despachos->inspector                 = $request->inspector;

        //Información
        $despachos->hora_inicio               = $request->hora_inicio;
        $despachos->hora_termino              = $request->hora_termino;
        $despachos->instructivo               = Str::upper($request->instructivo);
        $despachos->booking                   = Str::upper($request->booking);
        $despachos->cant_pallet               = $request->cant_pallet;
        $despachos->temperatura_seteo         = $request->temperatura_seteo;
        $despachos->tipo_termografo           = Str::upper($request->tipo_termografo);
        $despachos->tipo_termografo_2         = Str::upper($request->tipo_termografo_2);
        //Sellos
        $despachos->sellos_naviera            = Str::upper($request->sellos_naviera);
        $despachos->sellos_planta             = $request->sellos_planta;
        $despachos->sellos_sag_usda           = $request->sellos_sag_usda;
        $despachos->sellos_lavado             = $request->sellos_lavado;
        //Transporte
        $despachos->despachador               = Str::upper($request->despachador);
        $despachos->empresa_transporte        = Str::upper($request->empresa_transporte);
        $despachos->patente_camimon           = Str::upper($request->patente_camimon);
        $despachos->patente_carro             = Str::upper($request->patente_carro);
        $despachos->numero_guia               = $request->numero_guia;
        $despachos->chofer                    = Str::upper($request->chofer);
        $despachos->rut_chofer                = $request->rut_chofer;
        $despachos->telefono_chofer           = $request->telefono_chofer;
        //Otros
        $despachos->resolucion                = $request->resolucion;
        $despachos->observaciones             = Str::upper($request->observaciones);
        //Exterior Container
        $despachos->numero_exterior_container                     = $request->numero_exterior_container;
        $despachos->fabricacion_exterior_container                = $request->fabricacion_exterior_container;
        $despachos->agujeros_exterior_container                   = $request->agujeros_exterior_container;
        $despachos->sin_etiquetas_exterior_container              = $request->sin_etiquetas_exterior_container;
        $despachos->sello_pretrip_exterior_container              = $request->sello_pretrip_exterior_container;
        //Interior Container
        $despachos->pre_enfriado_interior_container               = $request->pre_enfriado_interior_container;
        $despachos->sin_etiqueta_interior_container               = $request->sin_etiqueta_interior_container;
        $despachos->suciedad_interior_container                   = $request->suciedad_interior_container;
        $despachos->seco_interior_container                       = $request->seco_interior_container;
        $despachos->plagas_interior_container                     = $request->plagas_interior_container;
        $despachos->olores_interior_container                     = $request->olores_interior_container;
        $despachos->hermetico_interior_container                  = $request->hermetico_interior_container;
        $despachos->espacios_libres_interior_container            = $request->espacios_libres_interior_container;
        //Inspeccion Carga
        $despachos->packing_list_inspeccion_carga                 = $request->packing_list_inspeccion_carga;
        $despachos->refigeracion_detenida_inspeccion_carga        = $request->refigeracion_detenida_inspeccion_carga;
        $despachos->temperaturas_inspeccion_carga                 = $request->temperaturas_inspeccion_carga;
        $despachos->bufandas_inspeccion_carga                     = $request->bufandas_inspeccion_carga;
        $despachos->identificacion_cajas_inspeccion_carga         = $request->identificacion_cajas_inspeccion_carga;
        $despachos->estado_carga_inspeccion_carga                 = $request->estado_carga_inspeccion_carga;
        $despachos->altura_inspeccion_carga                       = $request->altura_inspeccion_carga;
        $despachos->registro_temp_inspeccion_carga                = $request->registro_temp_inspeccion_carga;
        //Verificacion Cargas
        $despachos->termografos_verificacion_carga                = $request->termografos_verificacion_carga;
        $despachos->pallets_ordenados_inspeccion_carga            = $request->pallets_ordenados_inspeccion_carga;
        $despachos->cierre_carga_inspeccion_carga                 = $request->cierre_carga_inspeccion_carga;
        $despachos->sellos_doc_inspeccion_carga                   = $request->sellos_doc_inspeccion_carga;
        $despachos->etileno_inspeccion_carga                      = $request->etileno_inspeccion_carga;
        $despachos->verifica_temperatura_seteo                    = $request->verifica_temperatura_seteo;
        $despachos->save();





         //Muestra
         PlanoEstiba::where('consolidado_id', $despachos->id)
        ->update([
            "fecha"                => $despachos->fecha,
            "codigo"               => $despachos->codigo,
            "nave"                 => $despachos->nave,
            "exportadora"          => $despachos->exportadora,
            "recibidor"            => $despachos->recibidor,
            "especie"              => $despachos->especie,
            "puerto_salida"        => $despachos->puerto_salida,
            "pais_destino"         => $despachos->pais_destino,
            "puerto_destino"       => $despachos->puerto_destino,
            "planta"               => $despachos->planta,
            "contenedor"           => $despachos->contenedor,
            "instructivo"          => $despachos->instructivo,
            "booking"              => $despachos->booking,
            "temperatura_seteo"    => $despachos->temperatura_seteo,
            "inspector"            => $despachos->inspector,
            "sellos_naviera"       => $despachos->sellos_naviera,
            "sellos_planta"        => $despachos->sellos_planta,
            "sellos_sag_usda"      => $despachos->sellos_sag_usda,
            "sellos_lavado"        => $despachos->sellos_lavado,
        ]);





        return back()
            ->with('Guardar-registro', 'ok');
    }






    //DELETE
    public function Delete($id)
    {

        $imagenes        =  ImagenesConsolidado::where('consolidado_id', $id)->get();

        foreach ($imagenes as $delete) {
            $imagenesDelete = ImagenesConsolidado::where('id', $delete->id)->first();

             if(Storage::delete($imagenesDelete->imagenes)){
                $imagenesDelete->delete();
            }
         }


         $despachos  = ConsolidadoDespacho::find($id);
         $despachos->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }























    //*****************************PLANO ESTIBA************************************ */
    public function PlanoEstiba($id)
    {

        $despachos                   = ConsolidadoDespacho::find($id);

        $planolEstibaCount           = PlanoEstiba::where('consolidado_id', $despachos->id)->where('numero_orden', '!=', null)->count();
        $planolEstiba                = PlanoEstiba::orderBy('numero_orden', 'asc')->where('consolidado_id', $despachos->id)->where('numero_orden', '!=', null)->get();

        $planolEstibaCountSAsig      = PlanoEstiba::where('consolidado_id', $despachos->id)->where('numero_orden', '=', null)->count();
        $planolEstibaSAsig           = PlanoEstiba::orderBy('id', 'asc')->where('consolidado_id', $despachos->id)->where('numero_orden', '=', null)->get();

        $planoCount                  = PlanoEstiba::where('consolidado_id', $despachos->id)->count();



        return view('Despachos.Consolidados.PlanoEstiba')
            ->with('despachos', $despachos)
            ->with('planolEstibaCount', $planolEstibaCount)
            ->with('planolEstiba', $planolEstiba)
            ->with('planolEstibaCountSAsig', $planolEstibaCountSAsig)
            ->with('planolEstibaSAsig', $planolEstibaSAsig)
            ->with('planoCount', $planoCount);

    }







    //GUARDAR
    public function PlanoEstibaSave(Request $request, $id)
    {

        $despachos              = ConsolidadoDespacho::find($id);
        $muestrasEstibas        = $request->muestras_despachos;
        $tipoOrden              = $request->tipo_orden;

        $estibasCount           = PlanoEstiba::where('consolidado_id', $despachos->id)->count();
        $totalEstibasCount      = $estibasCount+$muestrasEstibas;


        if($totalEstibasCount > 30){

            return back()
                ->with('Validacion-CountEstibas', 'ok');


        } else {

            if($muestrasEstibas == ""  || $muestrasEstibas == 0){

                return back()
                    ->with('Validacion-MuestrasDespachos', 'ok');

            } else {



                $contador   = 1;
                $limite     = $muestrasEstibas;

                $array_int = [];

                while ($contador < $limite+1) {

                    $array_int[] = $contador++;

                }


                foreach($array_int as $key){

                    $muestras = new PlanoEstiba();

                    //Datos Despacho
                    $muestras->fecha                = $despachos->fecha;
                    $muestras->codigo               = $despachos->codigo;
                    $muestras->nave                 = $despachos->nave;
                    $muestras->exportadora          = $despachos->exportadora;
                    $muestras->recibidor            = $despachos->recibidor;
                    $muestras->especie              = $despachos->especie;
                    $muestras->puerto_salida        = $despachos->puerto_salida;
                    $muestras->pais_destino         = $despachos->pais_destino;
                    $muestras->puerto_destino       = $despachos->puerto_destino;
                    $muestras->planta               = $despachos->planta;
                    $muestras->contenedor           = $despachos->contenedor;
                    $muestras->instructivo          = $despachos->instructivo;
                    $muestras->booking              = $despachos->booking;
                    $muestras->temperatura_seteo    = $despachos->temperatura_seteo;
                    $muestras->inspector            = $despachos->inspector;
                    $muestras->sellos_naviera       = $despachos->sellos_naviera;
                    $muestras->sellos_planta        = $despachos->sellos_planta;
                    $muestras->sellos_sag_usda      = $despachos->sellos_sag_usda;
                    $muestras->sellos_lavado        = $despachos->sellos_lavado;

                    //Datos Muestras
                    $muestras->consolidado_id            = $despachos->id;
                    $muestras->save();

               }


               //GUARDAR TIPO DE ORDEN
               $despachos->tipo_orden    = $tipoOrden;
               $despachos->save();



               if($tipoOrden == 'AUTOMATICO'){

                    $muestrasEstibas = PlanoEstiba::where('consolidado_id', $despachos->id)->get();
                    $Num_2 = 1;
                    foreach($muestrasEstibas as $item){

                        $muestraFind = PlanoEstiba::find($item->id);

                        $NumCount = $Num_2++;

                        if($NumCount == 1 || $NumCount == 3 || $NumCount == 5 || $NumCount == 7 || $NumCount == 9 || $NumCount == 11 || $NumCount == 13 || $NumCount == 15 || $NumCount == 17 || $NumCount == 19 || $NumCount == 21 || $NumCount == 23 || $NumCount == 25 ||  $NumCount == 27 ||  $NumCount == 29){
                            $orientacion = 'IZQUIERDO';

                        } else if($NumCount == "") {

                            $orientacion = null;

                        } else {
                            $orientacion = 'DERECHO';
                        }

                        $muestraFind->numero_orden    = $NumCount;
                        $muestraFind->orientacion     = $orientacion;
                        $muestraFind->save();


                    }

               }



            }

        }






        return back()
                ->with('Guardar-registro', 'ok');


    }





    //EDITAR
    public function PlanoEstibaEditar($id)
    {

        $planos      = PlanoEstiba::find($id);
        $despachos   = ConsolidadoDespacho::find($planos->consolidado_id);


        return view('Despachos.Consolidados.EditarPlanoEstiba')
            ->with('planos', $planos)
            ->with('despachos', $despachos);

    }






    //UPDATE
    public function PlanoEstibaUpdate(Request $request)
    {


        foreach($request->muestra_id as $key => $items){

            $update['id']                              = $request->muestra_id[$key];
            $update['numero_pallet']                   = Str::upper($request->numero_pallet[$key]);
            $update['cajas']                           = $request->cajas[$key];
            $update['temperatura_1']                   = $request->temperatura_1[$key];
            $update['temperatura_2']                   = $request->temperatura_2[$key];
            $update['sentido']                         = $request->sentido[$key];
            $update['cumple']                          = $request->cumple[$key];
            $update['termografo']                      = Str::upper($request->termografo[$key]);


            DB::table('despachos_consolidados_plano_estibas')->where('id', $request->muestra_id[$key])->update($update);
        }

        return back()
            ->with('Update-registro', 'ok');


    }





    //UPDATE SIN ASIGNAR
    public function EstibaSinAsigUpdate(Request $request)
    {


        $despachos = ConsolidadoDespacho::find($request->despacho_id);



        foreach($request->muestra_id as $key => $items){

            $numeroOrdenExist = PlanoEstiba::where('consolidado_id', $despachos->id)->where('orientacion', '!=', null)->where('numero_orden', $request->numero_orden[$key])->count();


            if($numeroOrdenExist > 0){

                return back()
                    ->with('ValidacionNumeroOrden', 'ok');

            } else {


                $update['id']                              = $request->muestra_id[$key];
                $update['numero_orden']                    = $request->numero_orden[$key];
                $update['numero_pallet']                   = Str::upper($request->numero_pallet[$key]);
                $update['cajas']                           = $request->cajas[$key];
                $update['temperatura_1']                   = $request->temperatura_1[$key];
                $update['temperatura_2']                   = $request->temperatura_2[$key];
                $update['sentido']                         = $request->sentido[$key];
                $update['cumple']                          = $request->cumple[$key];
                $update['termografo']                      = Str::upper($request->termografo[$key]);

                $NumCount = $request->numero_orden[$key];

                if($NumCount == 1 || $NumCount == 3 || $NumCount == 5 || $NumCount == 7 || $NumCount == 9 || $NumCount == 11 || $NumCount == 13 || $NumCount == 15 || $NumCount == 17 || $NumCount == 19 || $NumCount == 21 || $NumCount == 23 || $NumCount == 25 ||  $NumCount == 27 ||  $NumCount == 29){
                    $orientacion = 'IZQUIERDO';

                } else if($NumCount == "") {

                    $orientacion = null;

                } else {
                    $orientacion = 'DERECHO';
                }

                $update['orientacion']                   = $orientacion;


                DB::table('despachos_consolidados_plano_estibas')->where('id', $request->muestra_id[$key])->update($update);

            }


        }


        return back()
                    ->with('Update-registro', 'ok');







        // $muestrasEstibas = PlanoEstiba::where('consolidado_id', $despachos->id)->get();

        // foreach($muestrasEstibas as $item){

        //      $muestraFind = PlanoEstiba::find($item->id);

        //      $NumCount = $muestraFind->numero_orden;

        //      if($NumCount == 1 || $NumCount == 3 || $NumCount == 5 || $NumCount == 7 || $NumCount == 9 || $NumCount == 11 || $NumCount == 13 || $NumCount == 15 || $NumCount == 17 || $NumCount == 19 || $NumCount == 21 || $NumCount == 23 || $NumCount == 25 ||  $NumCount == 27 ||  $NumCount == 29){
        //          $orientacion = 'IZQUIERDO';
        //      } else {
        //          $orientacion = 'DERECHO';
        //      }

        //      $muestraFind->orientacion     = $orientacion;
        //      $muestraFind->save();


        //      return back()
        //         ->with('Update-registro', 'ok');


        // }






    }






     //DELETE
     public function PlanoEstibaDelete(Request $request)
     {

        $despachos = ConsolidadoDespacho::find($request->despacho_id);

         $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = PlanoEstiba::where('id', $delete)->first();
            $imagenes->delete();

         }


         $estibasCount = PlanoEstiba::where('consolidado_id', $despachos->id)->count();

         if($estibasCount == 0){

            $despachos->tipo_orden    = null;
            $despachos->save();

         }

            return back()
                ->with('Delete-registro', 'ok');


     }




     //DELETE SIN ASIGNAR
     public function EstibaSinAsigDelete($id)
     {

        $estibas = PlanoEstiba::find($id);
        $estibas->delete();

        return back()
            ->with('Delete-Toast', 'ok');
     }













    //*************************************IMAGENES*********************************************** */
    public function Imagenes($id)
    {

        $despachos          = ConsolidadoDespacho::find($id);

        $imagenes           = ImagenesConsolidado::where('consolidado_id', $despachos->id)->get();
        $imagenCount        = ImagenesConsolidado::where('consolidado_id', $despachos->id)->count();

        $nombreImagenes     = NombreImagenDespacho::orderBy('nombre')->where('estado', 'Activo')->get();
        $imagenesSinAsignar = NombreImagenDespacho::orderBy('nombre')->where('estado', 'Activo')->get();




        return view('Despachos.Consolidados.Imagenes')
            ->with('despachos', $despachos)
            ->with('imagenes', $imagenes)
            ->with('imagenCount', $imagenCount)
            ->with('nombreImagenes', $nombreImagenes)
            ->with('imagenesSinAsignar', $imagenesSinAsignar);
    }







    //GUARDAR
    public function ImagenesSave(Request $request, $id)
    {

        $despachos          = ConsolidadoDespacho::find($id);

        $imagenCountExist   = ImagenesConsolidado::where('descripcion', $request->descripcion)->where('consolidado_id', $despachos->id)->count();

        foreach($request->destino as $key=>$destino){

            $gallery      = $request->destino[$key];
            $extension    = $request->destino[$key]->extension();
            $name         = Str::uuid().'.'.$extension;

            $ruta         = storage_path().'/app/public/Despachos/Img-Consolidados/'.$name;
            Image::make($request->destino[$key])->resize(640, 480)->save($ruta);



            $imagenes = new ImagenesConsolidado();

            $imagenes->imagenes                           = 'public/Despachos/Img-Consolidados/'.$name;
            $imagenes->consolidado_id                     = $despachos->id;
            $imagenes->descripcion                        = $request->descripcion;
            $imagenes->save();


        }


        return back()
            ->with('Guardar-registro', 'ok');


    }









    //UPDATE
    public function ImagenesUpdate(Request $request)
    {

        foreach($request->imagen as $key => $items){

            $update['id']                              = $request->imagen[$key];
            $update['descripcion']                     = Str::upper($request->descripcion[$key]);


            DB::table('despachos_consolidados_imagenes')->where('id', $request->imagen[$key])->update($update);

        }

        return back()
            ->with('Update-registro', 'ok');
    }





    //ELIMINAR
    public function ImagenesDelete(Request $request)
    {

        $deletes = $request->borrarRegistros;

         foreach ($deletes as $delete) {

            $imagenes = ImagenesConsolidado::where('id', $delete)->first();

             if(Storage::delete($imagenes->imagenes)){
                $imagenes->delete();

            }
         }


        return back()
            ->with('Delete-registro', 'ok');
    }












    //****************************INFORME PDF****************************** */
    public function InformePDF($id)
    {

        $fecha     = Carbon::now();

        $despachos              = ConsolidadoDespacho::find($id);
        $planolEstibaCount      = PlanoEstiba::where('consolidado_id', $despachos->id)->count();
        $estibaIzquierda        = PlanoEstiba::orderBy('numero_orden', 'asc')->where('consolidado_id', $despachos->id)->where('orientacion', 'IZQUIERDO')->get();
        $estibaDerecha          = PlanoEstiba::orderBy('numero_orden', 'asc')->where('consolidado_id', $despachos->id)->where('orientacion', 'DERECHO')->get();

        $imagenesDespacho       = ImagenesConsolidado::where('consolidado_id', $despachos->id)->get();
        $imagenesDespachoCount  = ImagenesConsolidado::where('consolidado_id', $despachos->id)->count();


        $pdf = PDF::loadView('Despachos.Consolidados.InformePDF',
             compact(
                 'fecha',
                 'despachos',
                 'estibaIzquierda',
                 'estibaDerecha',
                 'imagenesDespacho',
                 'imagenesDespachoCount',

             ));

             $pdf->set_option('isRemoteEnabled', true);
             $pdf->set_option('defaultFont', 'sans-serif');
            //  $pdf->setPaper('LETTER', 'landscape');


             return $pdf->stream('Informe Consolidado de Despachos.Pdf');


    }







}
