<?php

namespace App\Http\Controllers\Sadema\CamaraMantencion;

use App\Http\Controllers\Controller;
use App\Models\Especies\Especie;
use App\Models\Especies\Variedad;
use App\Models\Sadema\CamaraMantencion\CamaraMantencion;
use App\Models\Sadema\CamaraMantencion\CamaraMantencionMuestra;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class MuestrasController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }






    //GUARDAR MUESTRAS
    public function Save(Request $request, $id)
    {

        $camaras       = CamaraMantencion::find($id);

        $especies      = Especie::find($request->especie_id);
        $variedades    = Variedad::find($request->variedad_id);

        $muestraExist = CamaraMantencionMuestra::where('registro_id', $id)
            ->where('hora', $request->hora)
            ->where('especie_id', $especies->id)
            ->where('variedad_id', $variedades->id)
            ->where('envase', $request->envase)
            ->where('fecha_embalaje', $request->fecha_embalaje)
            ->where('folio_lote', $request->folio_lote)
            ->where('deshielo', $request->deshielo)
            ->where('temp_pulpa_1', $request->temp_pulpa_1)
            ->where('temp_pulpa_2', $request->temp_pulpa_2)
            ->where('temp_ambiente', $request->temp_ambiente)
            ->count();


            $HoraInicio          = $camaras->fecha->format('H:i:s');
            $sumaHoraInicio      = $camaras->fecha->addHours(10);
            $horaFinal           = $sumaHoraInicio->format('H:i:s');
            $horaMuestra         = $request->hora;





        // if($muestraExist > 0){

        //     return back()
        //         ->with('ValidacionMuestra', 'ok');

        // } else {


        // }




            $muestras = new CamaraMantencionMuestra();
            $muestras->codigo                          = $camaras->codigo;
            $muestras->temporada                       = $camaras->temporada;
            $muestras->fecha                           = $camaras->fecha;
            $muestras->hora_inicio                     = $camaras->hora_inicio;
            $muestras->camara                          = $camaras->camara;
            $muestras->observaciones                   = $camaras->observaciones;
            $muestras->estado                          = $camaras->estado;


            //MUESTRAS
            // $muestras->operador_inicio                 = $request->operador_inicio;
            // $muestras->operador_termino                = $request->operador_termino;
            $muestras->hora                            = $request->hora;
            $muestras->especie                         = $especies->nombre;
            $muestras->especie_id                      = $especies->id;
            $muestras->variedad                        = $variedades->nombre;
            $muestras->variedad_id                     = $variedades->id;
            $muestras->envase                          = $request->envase;
            $muestras->fecha_embalaje                  = $request->fecha_embalaje;
            $muestras->folio_lote                      = Str::upper($request->folio_lote);
            $muestras->deshielo                        = $request->deshielo;
            $muestras->temp_pulpa_1                    = $request->temp_pulpa_1;
            $muestras->temp_pulpa_2                    = $request->temp_pulpa_2;
            $muestras->temp_ambiente                   = $request->temp_ambiente;
            $muestras->observaciones_muestra           = $request->observaciones_muestra;
            $muestras->registro_id                     = $camaras->id;
            $muestras->save();



            $createdAt     = Carbon::parse($muestras->created_at)->format('Y-m-d');
            $fechaReporte  = $camaras->fecha->format('Y-m-d');



            if($horaMuestra < $horaFinal   && $createdAt == $fechaReporte){

            $operadorInicio    =  $camaras->operador_inicio;
            $operadorTermino   =  '';

            } else {
                $operadorInicio    =  '';
                $operadorTermino   =  $camaras->operador_termino;
            }




            $findMuestra = CamaraMantencionMuestra::find($muestras->id);
            $findMuestra->operador_inicio     = $operadorInicio;
            $findMuestra->operador_termino    = $operadorTermino;
            $findMuestra->save();





            return back()
                ->with('Guardar-registro', 'ok');





    }







    //EDITAR
    public function Edit($id)
    {

        $muestras       = CamaraMantencionMuestra::find($id);
        $camaras        = CamaraMantencion::find($muestras->registro_id);
        $especies       = Especie::orderBy('nombre')->where('estado', 'Activo')->get();



        return view('Sadema.CamaraMantencion.EditarMuestra')
            ->with('muestras', $muestras)
            ->with('camaras', $camaras)
            ->with('especies', $especies);

    }






    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras       = CamaraMantencionMuestra::find($id);
        $camaras        = CamaraMantencion::find($muestras->registro_id);

        $especies      = Especie::find($request->especie_id);
        $variedades    = Variedad::find($request->variedad_id);


        $HoraInicio          = $camaras->fecha->format('H:i:s');
        $sumaHoraInicio      = $camaras->fecha->addHours(10);
        $horaFinal           = $sumaHoraInicio->format('H:i:s');
        $horaMuestra         = $request->hora;



        //MUESTRAS
        $muestras->hora                            = $request->hora;
        $muestras->especie                         = $especies->nombre;
        $muestras->especie_id                      = $especies->id;
        $muestras->variedad                        = $variedades->nombre;
        $muestras->variedad_id                     = $variedades->id;
        $muestras->envase                          = $request->envase;
        $muestras->fecha_embalaje                  = $request->fecha_embalaje;
        $muestras->folio_lote                      = Str::upper($request->folio_lote);
        $muestras->deshielo                        = $request->deshielo;
        $muestras->temp_pulpa_1                    = $request->temp_pulpa_1;
        $muestras->temp_pulpa_2                    = $request->temp_pulpa_2;
        $muestras->temp_ambiente                   = $request->temp_ambiente;
        $muestras->observaciones_muestra           = $request->observaciones_muestra;
        $muestras->save();



        $createdAt     = Carbon::parse($muestras->created_at)->format('Y-m-d');
        $fechaReporte  = $camaras->fecha->format('Y-m-d');



        if($horaMuestra < $horaFinal   && $createdAt == $fechaReporte){

          $operadorInicio    =  $camaras->operador_inicio;
          $operadorTermino   =  '';

        } else {
            $operadorInicio    =  '';
            $operadorTermino   =  $camaras->operador_termino;
        }




        $findMuestra = CamaraMantencionMuestra::find($muestras->id);
        $findMuestra->operador_inicio     = $operadorInicio;
        $findMuestra->operador_termino    = $operadorTermino;
        $findMuestra->save();


        return redirect()->route('sadema.camaraMantencion.edit', $camaras->id)
            ->with('Update-registro', 'ok');



    }






    //DELETE
    public function Delete($id)
    {

        $muestras = CamaraMantencionMuestra::find($id);
        $muestras->delete();


        return back()
            ->with('Delete-Toast', 'ok');

    }












}
