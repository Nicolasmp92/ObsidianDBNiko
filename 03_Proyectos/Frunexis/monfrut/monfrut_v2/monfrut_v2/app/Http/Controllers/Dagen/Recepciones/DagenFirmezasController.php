<?php

namespace App\Http\Controllers\Dagen\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Dagen\Recepciones\DagenRecepcion;
use App\Models\Dagen\Recepciones\DagenRecepcionFirmeza;
use App\Models\Dagen\Recepciones\DagenRecepcionMuestra;
use Illuminate\Http\Request;

class DagenFirmezasController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }




    //INDEX
    public function Index($id, $muestra)
    {


        $recepciones     = DagenRecepcion::find($id);
        $muestraFisrt    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $firmezas        = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();




        //Firmezas
        $colorCubrimiento      = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_cubrimiento');
        $PSI_Mejilla           = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('psi_mejilla');
        $BrixAvg               = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('brix');


        return view('Dagen.Recepciones.FirmezasMuestras')
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('firmezas', $firmezas)
            //Resultados
            ->with('colorCubrimiento', $colorCubrimiento)
            ->with('PSI_Mejilla', $PSI_Mejilla)
            ->with('BrixAvg', $BrixAvg);

    }






    //GUARDAR
    public function Save(Request $request, $id)
    {
        $recepciones     = DagenRecepcion::find($id);
        $muestraFisrt    = DagenRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->first();
        $Numero          = $request->muestra_numero;

        $numeroMuestraLast    = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->latest()->first();
        $muestrasCount        = DagenRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->count();



       if($muestrasCount > 0){

            if($numeroMuestraLast == ""){
                $incrementador = 0+1;
            }
            else{
                $incrementador = $numeroMuestraLast->muestra+1;
            }

       } else {

            $incrementador = 0+1;
       }


        $muestras       = new DagenRecepcionFirmeza();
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
        $muestras->fecha_cosecha             = $recepciones->fecha_cosecha;
        $muestras->fecha_recepcion           = $recepciones->fecha_recepcion;
        $muestras->fecha_inspeccion          = $recepciones->fecha_inspeccion;
        $muestras->lote                      = $recepciones->lote;
        $muestras->guia                      = $recepciones->guia;
        $muestras->bins                      = $recepciones->bins;
        $muestras->sdp                       = $recepciones->sdp;
        $muestras->planta                    = $recepciones->planta;
        $muestras->numero                     = $Numero;

        //Request
        $muestras->muestra                   = $incrementador;
        $muestras->color_cubrimiento         = $request->color_cubrimiento;
        $muestras->psi_mejilla               = $request->psi_mejilla;
        $muestras->brix                      = $request->brix;
        $muestras->recepcion_id              = $recepciones->id;
        $muestras->save();




        return back()
            ->with('Guardar-registro', 'ok');



    }









    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras       = DagenRecepcionFirmeza::find($id);

        //Request
        $muestras->color_cubrimiento         = $request->color_cubrimiento;
        $muestras->psi_mejilla               = $request->psi_mejilla;
        $muestras->brix                      = $request->brix;
        $muestras->save();


        return back()
            ->with('Update-registro', 'ok');

    }









    //DELETE
    public function Delete($id)
    {

        $firmezas = DagenRecepcionFirmeza::find($id);
        $firmezas->delete();

        return back()
            ->with('Delete-toats', 'ok');
    }




}
