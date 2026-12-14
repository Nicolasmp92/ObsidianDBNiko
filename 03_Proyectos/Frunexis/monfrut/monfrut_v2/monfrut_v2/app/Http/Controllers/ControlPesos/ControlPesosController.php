<?php

namespace App\Http\Controllers\ControlPesos;

use App\Exports\ControlPesos\ControlPesosExport;
use App\Http\Controllers\Controller;
use App\Models\ControlPesos\ControlPeso;
use App\Models\ControlPesos\ControlPesoEmbalaje;
use App\Models\ControlPesos\ControlPesoMuestra;
use App\Models\Data\Planta;
use App\Models\Especies\Especie;
use App\Models\Exportadoras\Exportadora;
use App\Models\Exportadoras\ExportadoraEmbalaje;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;




class ControlPesosController extends Controller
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

          //Busqueda Fechas
          if($request->start_date == ""){
          $fromDate           = $temporada->fecha_inicio;
          $toDate             = $temporada->fecha_termino;
          } else{
          $fromDate           = $request->start_date;
          $toDate             = $request->end_date;
          }



          //Request
          $RequestEspecies          = $request->especie_id;
          $RequestExportadoras      = $request->exportadora_id;



          $sellados      = ControlPeso::whereBetween('fecha', [$fromDate, $toDate])
            ->Especies($RequestEspecies)
            ->Exportadoras($RequestExportadoras)
            ->orderBy('id', 'Desc')
            ->paginate(10);




        $especies          = Especie::orderBy('id', 'asc')->get();
        $exportadoras      = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas           = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount      = Planta::count();
        $hora              = now()->isoFormat('HH:mm');


        return view('ControlPesos.Index')
          ->with('sellados', $sellados)
          ->with('especies', $especies)
          ->with('exportadoras', $exportadoras)
          ->with('plantas', $plantas)
          ->with('plantasCount', $plantasCount)
          ->with('hora', $hora);





    }






    //GUARDAR
    public function Save(Request $request)
    {

        $especie        = Especie::find($request->especie_id);
        $exportadora    = Exportadora::find($request->exportadora_id);
        $embalajeFind   = ExportadoraEmbalaje::find($request->embalaje_id);

        $controlPesosExist   = ControlPeso::where('fecha', $request->fecha)->where('turno', $request->turno)->where('especie_id', $especie->id)->where('exportadora_id', $exportadora->id)->count();

        if($controlPesosExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $controlPesos     = new ControlPeso();
            $controlPesos->fecha                  = $request->fecha;
            $controlPesos->turno                  = $request->turno;
            $controlPesos->especie                = $especie->nombre;
            $controlPesos->especie_id             = $especie->id;
            $controlPesos->exportadora            = $exportadora->nombre;
            $controlPesos->exportadora_id         = $exportadora->id;
            $controlPesos->planta                 = $request->planta;
            $controlPesos->save();


            //Embalajes
            $embalajes    = new ControlPesoEmbalaje();
            $embalajes->fecha                   = $controlPesos->fecha;
            $embalajes->turno                   = $controlPesos->turno;
            $embalajes->especie                 = $controlPesos->especie;
            $embalajes->especie_id              = $controlPesos->especie_id;
            $embalajes->exportadora             = $controlPesos->exportadora;
            $embalajes->exportadora_id          = $controlPesos->exportadora_id;
            $embalajes->planta                  = $controlPesos->planta;



            $embalajes->embalaje              = $embalajeFind->embalaje;
            $embalajes->embalaje_id           = $embalajeFind->id;
            $embalajes->etiqueta              = $embalajeFind->etiqueta;
            $embalajes->peso_std              = $embalajeFind->peso_std;
            $embalajes->tara_gramos           = $request->tara_gramos;
            $embalajes->numero                = '1';
            $embalajes->control_peso_id       = $controlPesos->id;
            $embalajes->save();




            return redirect(url('ControlPesos/Embalaje', ['id' => $controlPesos->id, 'muestra' => $embalajes->numero]))
                ->with('Guardar-registro', 'ok');

        }


    }








    //INFO
    public function Info($id)
    {

        $controlPesos = ControlPeso::find($id);

        $especies          = Especie::orderBy('id', 'asc')->get();
        $exportadoras      = Exportadora::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantas           = Planta::orderBy('nombre')->where('estado', 'Activo')->get();
        $plantasCount      = Planta::count();
        $embalajes         = ControlPesoEmbalaje::where('control_peso_id', $controlPesos->id)->get();
        $embalajesData     = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $controlPesos->especie_id)->where('exportadora_id', $controlPesos->exportadora_id)->where('estado', 'Activo')->get();


        return view('ControlPesos.Informacion')
            ->with('controlPesos', $controlPesos)
            ->with('especies', $especies)
            ->with('exportadoras', $exportadoras)
            ->with('plantas', $plantas)
            ->with('plantasCount', $plantasCount)
            ->with('embalajes', $embalajes)
            ->with('embalajesData', $embalajesData);



    }





    //INFO UPDATE
    public function InfoUpdate(Request $request, $id)
    {

        $controlPesos   = ControlPeso::find($id);
        $especie        = Especie::find($request->especie_id);
        $exportadora    = Exportadora::find($request->exportadora_id);

        $fechaRequest   = Carbon::parse($request->fecha);
        $fecha = $fechaRequest->format('Y-m-d');

        $controlPesosExist   = ControlPeso::where('fecha', $fecha)->where('turno', $request->turno)->where('especie_id', $especie->id)->where('exportadora_id', $exportadora->id)->where('id', '!=', $controlPesos->id)->count();

        if($controlPesosExist > 0){

            return back()
                ->with('Validacion', 'ok');

        } else {

            $controlPesos->fecha                  = $request->fecha;
            $controlPesos->turno                  = $request->turno;
            $controlPesos->especie                = $especie->nombre;
            $controlPesos->especie_id             = $especie->id;
            $controlPesos->exportadora            = $exportadora->nombre;
            $controlPesos->exportadora_id         = $exportadora->id;
            $controlPesos->planta                 = $request->planta;
            $controlPesos->save();


        //Embalaje
        ControlPesoEmbalaje::where('control_peso_id', $controlPesos->id)
        ->update([
            "fecha"                   => $controlPesos->fecha,
            "turno"                   => $controlPesos->proceso,
            "especie"                 => $controlPesos->especie,
            "especie_id"              => $controlPesos->especie_id,
            "exportadora"             => $controlPesos->exportadora,
            "exportadora_id"          => $controlPesos->exportadora_id,
            "planta"                  => $controlPesos->planta,
        ]);


        //Muestras
        ControlPesoMuestra::where('control_peso_id', $controlPesos->id)
        ->update([
            "fecha"                   => $controlPesos->fecha,
            "turno"                   => $controlPesos->proceso,
            "especie"                 => $controlPesos->especie,
            "especie_id"              => $controlPesos->especie_id,
            "exportadora"             => $controlPesos->exportadora,
            "exportadora_id"          => $controlPesos->exportadora_id,
            "planta"                  => $controlPesos->planta,
        ]);





            return back()
                ->with('Guardar-registro', 'ok');

        }

    }





    //DELETE
    public function Delete($id)
    {

         $controlPesos    = ControlPeso::find($id);
         $controlPesos->delete();



        return back()
            ->with('Delete-registro', 'ok');


    }

















        //*****************************EMBALAJE***************************** */
        public function EmbalajeIndex($id, $muestra)
        {

            $controlPesos       = ControlPeso::find($id);
            $embalajeSelect     = ControlPesoEmbalaje::where('control_peso_id', $controlPesos->id)->where('numero', $muestra)->first();
            $embalajes          = ControlPesoEmbalaje::where('control_peso_id', $controlPesos->id)->get();
            $embalajesData      = ExportadoraEmbalaje::orderBy('embalaje')->where('especie_id', $controlPesos->especie_id)->where('exportadora_id', $controlPesos->exportadora_id)->where('estado', 'Activo')->get();
            $hora               = now()->isoFormat('HH:mm');


            return view('ControlPesos.Embalaje')
                ->with('controlPesos', $controlPesos)
                ->with('embalajeSelect', $embalajeSelect)
                ->with('embalajes', $embalajes)
                ->with('embalajesData', $embalajesData)
                ->with('hora', $hora);

        }








         //GUARDAR NUEVO EMBALAJE
         public function EmbalajeSave(Request $request, $id)
         {


             $controlPesos      = ControlPeso::find($id);
             $embalaje          = ExportadoraEmbalaje::find($request->embalaje_id);



             $lastIdEmb          = ControlPesoEmbalaje::where('control_peso_id', $controlPesos->id)->latest()->first();
             $embalajeExist      = ControlPesoEmbalaje::where('control_peso_id', $controlPesos->id)->where('embalaje_id', $embalaje->id)->count();



             if($embalajeExist > 0){

                 return back()
                     ->with('ValidacionEmbalaje', 'ok');

             } else{

                 $embalajes = new ControlPesoEmbalaje();

                 //Info General
                $embalajes->fecha                   = $controlPesos->fecha;
                $embalajes->turno                   = $controlPesos->turno;
                $embalajes->especie                 = $controlPesos->especie;
                $embalajes->especie_id              = $controlPesos->especie_id;
                $embalajes->exportadora             = $controlPesos->exportadora;
                $embalajes->exportadora_id          = $controlPesos->exportadora_id;
                $embalajes->planta                  = $controlPesos->planta;


                $embalajes->embalaje              = $embalaje->embalaje;
                $embalajes->embalaje_id           = $embalaje->id;
                $embalajes->etiqueta              = $embalaje->etiqueta;
                $embalajes->peso_std              = $embalaje->peso_std;
                $embalajes->tara_gramos           = $request->tara_gramos;
                $embalajes->numero                = $lastIdEmb->numero+1;
                $embalajes->control_peso_id       = $controlPesos->id;
                $embalajes->save();



                 return redirect(url('ControlPesos/Embalaje', ['id' => $controlPesos->id, $embalajes->numero]))
                     ->with('Guardar-registro', 'ok');

             }


         }








        //UPDATE EMBALAJE
        public function EmbalajeUpdate(Request $request, $id)
        {

            $embalajeUso      = ControlPesoEmbalaje::find($id);
            $controlPesos     = ControlPeso::find($embalajeUso->control_peso_id);

            $embalaje         = ExportadoraEmbalaje::find($request->embalaje_id);

            $embalajeExist    = ControlPesoEmbalaje::where('control_peso_id', $controlPesos->id)->where('embalaje_id', $embalaje->id)->where('id', '!=', $embalajeUso->id)->count();

            if($embalajeExist > 0){

                return back()
                     ->with('ValidacionEmbalaje', 'ok');

            } else {

                 //Embalaje
                $embalajeUso->embalaje              = $embalaje->embalaje;
                $embalajeUso->embalaje_id           = $embalaje->id;
                $embalajeUso->etiqueta              = $embalaje->etiqueta;
                $embalajeUso->peso_std              = $embalaje->peso_std;
                $embalajeUso->tara_gramos           = $request->tara_gramos;
                $embalajeUso->save();

                //Muestra
                ControlPesoMuestra::where('embalaje_id', $embalajeUso->id)
                ->update([
                    "embalaje"                    => $embalajeUso->embalaje,
                    "embalaje_id"                 => $embalajeUso->id,
                    "etiqueta"                    => $embalajeUso->etiqueta,
                    "peso_std"                    => $embalajeUso->peso_std,
                    "tara_gramos"                 => $embalajeUso->tara_gramos,
                ]);





                return back()
                ->with('Update-registro', 'ok');

            }




        }







        //DELETE EMABALJE
        public function EmbalajeDelete($id)
        {

            $embalaje    = ControlPesoEmbalaje::find($id);


            if(ControlPesoEmbalaje::find($id)){

                //Eliminar Muestras
                $muestras  = ControlPesoMuestra::where('embalaje_id', $embalaje->id)->where('control_peso_id', $embalaje->control_peso_id)->get();

                foreach($muestras as $mues){
                    $muestrasDelete = ControlPesoMuestra::find($mues->id);
                    $muestrasDelete->delete();

                }

            }

            $embalaje->delete();


            return back()
                ->with('Delete-Toast', 'ok');
        }












        //*****************************INFORMES***************************** */
        public function PDF($id)
        {

            $fecha                 = Carbon::now();
            $controlPesos          = ControlPeso::find($id);
            $embalajesPesos        = ControlPesoEmbalaje::where('control_peso_id', $controlPesos->id)->get();

            $muestrasCount        = ControlPesoMuestra::where('control_peso_id', $controlPesos->id)->count();

            $muestrasBajoPeso     = ControlPesoMuestra::where('control_peso_id', $controlPesos->id)->where('nota', 2)->count();
            $muestrasSobrePeso    = ControlPesoMuestra::where('control_peso_id', $controlPesos->id)->where('nota', 1)->count();


            if($muestrasCount > 0){
                $PorcentSobrePeso    = $muestrasSobrePeso*100/$muestrasCount;
                $PorcentBajoPeso     = $muestrasBajoPeso*100/$muestrasCount;
            } else {
                $PorcentSobrePeso    = 0;
                $PorcentBajoPeso     = 0;
            }


            $muestrasTotales = ControlPesoMuestra::orderBy('embalaje_id', 'asc')->where('control_peso_id', $controlPesos->id)->get();

            $pdf = PDF::loadView('ControlPesos.PDFInforme',
                compact(
                'fecha',
                'controlPesos',
                'embalajesPesos',
                'PorcentSobrePeso',
                'PorcentBajoPeso',
                'muestrasTotales',
                ));

                $pdf->set_option('isRemoteEnabled', true);
                $pdf->set_option('defaultFont', 'sans-serif');
                //  $pdf->setPaper('LETTER', 'landscape');


                return $pdf->stream('Informe de Pesos'.' '.$controlPesos->exportadora.'-'.'Fecha Inspección-'.$controlPesos->fecha->format('d-m-Y').'.pdf');


        }







        public function Excel($id)
        {

            $controlPesos         = ControlPeso::find($id);
            $muestrasCount        = ControlPesoMuestra::orderBy('embalaje_id', 'asc')->where('control_peso_id', $controlPesos->id)->count();


            if($muestrasCount > "3000"){

                return back()
                    ->with('ValidacionDescarga', 'ok');


            } else {

                return Excel::download(new ControlPesosExport($controlPesos), 'Control de Pesos - QC MANAGER.xlsx');
            }


        }












}
