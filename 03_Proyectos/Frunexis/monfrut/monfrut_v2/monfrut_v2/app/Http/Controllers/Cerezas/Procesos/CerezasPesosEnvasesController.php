<?php

namespace App\Http\Controllers\Cerezas\Procesos;

use App\Http\Controllers\Controller;
use App\Models\Cerezas\Procesos\CerezasProceso;
use App\Models\Cerezas\Procesos\CerezasProcesoEmbalaje;
use App\Models\Cerezas\Procesos\CerezasProcesoPesosEnvase;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class CerezasPesosEnvasesController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR
    public function Save(Request $request, $id)
    {


        $procesos           = CerezasProceso::find($id);
        $embalajeSelect     = CerezasProcesoEmbalaje::find($request->embalaje_id);


        $muestras  = new CerezasProcesoPesosEnvase();

        //Info General
        $muestras->temporada                 = $procesos->temporada;
        $muestras->proceso                   = $procesos->proceso;
        $muestras->codigo                    = $procesos->codigo;
        $muestras->exportadora               = $procesos->exportadora;
        $muestras->exportadora_id            = $procesos->exportadora_id;
        $muestras->productor                 = $procesos->productor;
        $muestras->productor_id              = $procesos->productor_id;
        $muestras->campo_id                  = $procesos->campo_id;
        $muestras->campo                     = $procesos->campo;
        $muestras->csg                       = $procesos->csg;
        $muestras->especie                   = $procesos->especie;
        $muestras->especie_id                = $procesos->especie_id;
        $muestras->variedad                  = $procesos->variedad;
        $muestras->variedad_id               = $procesos->variedad_id;
        $muestras->fecha_proceso             = $procesos->fecha_proceso;
        $muestras->turno                     = $procesos->turno;
        $muestras->planta                    = $procesos->planta;

        //Muestra
        $muestras->hora                      = $request->hora;
        $muestras->inspector                 = $request->inspector;
        $muestras->embalaje_id               = $embalajeSelect->id;
        $muestras->embalaje                  = $embalajeSelect->embalaje;
        $muestras->envase                    = $embalajeSelect->envase;
        $muestras->categoria                 = $embalajeSelect->categoria;
        $muestras->etiqueta                  = $embalajeSelect->etiqueta;
        $muestras->tipo_envase               = $request->tipo_envase;
        $muestras->peso_min                  = $request->peso_min;
        $muestras->peso_1                    = $request->peso_1;
        $muestras->peso_2                    = $request->peso_2;
        $muestras->peso_3                    = $request->peso_3;
        $muestras->peso_4                    = $request->peso_4;
        $muestras->peso_5                    = $request->peso_5;
        $muestras->peso_6                    = $request->peso_6;
        $muestras->peso_7                    = $request->peso_7;
        $muestras->peso_8                    = $request->peso_8;
        $muestras->peso_9                    = $request->peso_9;
        $muestras->peso_10                   = $request->peso_10;
        $muestras->aceptado_porcent          = $request->aceptado_porcent;
        $muestras->observaciones             = Str::upper($request->observaciones);
        $muestras->proceso_id                = $procesos->id;
        $muestras->save();




        return back()
            ->with('Guardar-registro', 'ok');

    }






    //EDITAR
    public function Edit($id)
    {

        $muestras    = CerezasProcesoPesosEnvase::find($id);
        $procesos    = CerezasProceso::find($muestras->proceso_id);


        return view('Cerezas.Procesos.EditarPesosEnvases')
            ->with('muestras', $muestras)
            ->with('procesos', $procesos);

    }





    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras           = CerezasProcesoPesosEnvase::find($id);
        $procesos           = CerezasProceso::find($muestras->proceso_id);
        $embalajeSelect     = CerezasProcesoEmbalaje::find($request->embalaje_id);


         //Muestra
         $muestras->hora                      = $request->hora;
         $muestras->inspector                 = $request->inspector;
         $muestras->embalaje_id               = $embalajeSelect->id;
         $muestras->embalaje                  = $embalajeSelect->embalaje;
         $muestras->envase                    = $embalajeSelect->envase;
         $muestras->categoria                 = $embalajeSelect->categoria;
         $muestras->etiqueta                  = $embalajeSelect->etiqueta;
         $muestras->tipo_envase               = $request->tipo_envase;
         $muestras->peso_min                  = $request->peso_min;
         $muestras->peso_1                    = $request->peso_1;
         $muestras->peso_2                    = $request->peso_2;
         $muestras->peso_3                    = $request->peso_3;
         $muestras->peso_4                    = $request->peso_4;
         $muestras->peso_5                    = $request->peso_5;
         $muestras->peso_6                    = $request->peso_6;
         $muestras->peso_7                    = $request->peso_7;
         $muestras->peso_8                    = $request->peso_8;
         $muestras->peso_9                    = $request->peso_9;
         $muestras->peso_10                   = $request->peso_10;
         $muestras->aceptado_porcent          = $request->aceptado_porcent;
         $muestras->observaciones             = Str::upper($request->observaciones);
         $muestras->save();



        return redirect(url('Cerezas/Procesos/Embalaje', ['id' => $procesos->id, 'muestra' => $muestras->Embalaje->numero ]))
        ->with('Update-registro', 'ok');

    }






    //DELETE
    public function Delete($id)
    {

        $muestras           = CerezasProcesoPesosEnvase::find($id);
        $muestras->delete();


        return back()
            ->with('Delete-registro', 'ok');
    }





}
