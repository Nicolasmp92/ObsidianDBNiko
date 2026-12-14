<?php

namespace App\Http\Controllers\Carozos\Recepciones;

use App\Http\Controllers\Controller;
use App\Models\Carozos\Recepciones\CarozosRecepcion;
use App\Models\Carozos\Recepciones\CarozosRecepcionFirmeza;
use App\Models\Carozos\Recepciones\CarozosRecepcionMuestra;
use Illuminate\Http\Request;

class CarozosFirmezasController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }




    //INDEX
    public function Index($id, $muestra)
    {


        $recepciones     = CarozosRecepcion::find($id);
        $muestraFisrt    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->first();
        $firmezas        = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestra)->get();




        //Firmezas
        $colorCubrimiento      = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_cubrimiento');
        $colorFondo            = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('color_fondo');
        $FirmezaHombros        = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_hombros');
        $Mejilla_1             = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('mejilla_1');
        $Mejilla_2             = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('mejilla_2');
        $FirmezaPunta          = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_punta');
        $FirmezaSutura         = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('firmeza_sutura');
        $BrixAvg               = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $muestraFisrt->numero)->avg('brix');


        return view('Carozos.Recepciones.FirmezasMuestras')
            ->with('recepciones', $recepciones)
            ->with('muestraFisrt', $muestraFisrt)
            ->with('firmezas', $firmezas)
            //Resultados
            ->with('colorCubrimiento', $colorCubrimiento)
            ->with('colorFondo', $colorFondo)
            ->with('FirmezaHombros', $FirmezaHombros)
            ->with('Mejilla_1', $Mejilla_1)
            ->with('Mejilla_2', $Mejilla_2)
            ->with('FirmezaPunta', $FirmezaPunta)
            ->with('FirmezaSutura', $FirmezaSutura)
            ->with('BrixAvg', $BrixAvg);
    }






    //GUARDAR
    public function Save(Request $request, $id)
    {
        $recepciones     = CarozosRecepcion::find($id);
        $muestraFisrt    = CarozosRecepcionMuestra::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->first();
        $Numero          = $request->muestra_numero;

        $numeroMuestraLast    = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->latest()->first();
        $muestrasCount        = CarozosRecepcionFirmeza::where('recepcion_id', $recepciones->id)->where('numero', $request->muestra_numero)->count();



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


        $muestras       = new CarozosRecepcionFirmeza();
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

        //Request
        $muestras->muestra                   = $incrementador;
        $muestras->color_cubrimiento         = $request->color_cubrimiento;
        $muestras->color_fondo               = $request->color_fondo;
        $muestras->firmeza_hombros           = $request->firmeza_hombros;
        $muestras->mejilla_1                 = $request->mejilla_1;
        $muestras->mejilla_2                 = $request->mejilla_2;
        $muestras->firmeza_punta             = $request->firmeza_punta;
        $muestras->firmeza_sutura            = $request->firmeza_sutura;
        $muestras->brix                      = $request->brix;
        $muestras->recepcion_id              = $recepciones->id;
        $muestras->save();




        return back()
            ->with('Guardar-registro', 'ok');



    }









    //UPDATE
    public function Update(Request $request, $id)
    {

        $muestras       = CarozosRecepcionFirmeza::find($id);

        //Request
        $muestras->color_cubrimiento         = $request->color_cubrimiento;
        $muestras->color_fondo               = $request->color_fondo;
        $muestras->firmeza_hombros           = $request->firmeza_hombros;
        $muestras->mejilla_1                 = $request->mejilla_1;
        $muestras->mejilla_2                 = $request->mejilla_2;
        $muestras->firmeza_punta             = $request->firmeza_punta;
        $muestras->firmeza_sutura            = $request->firmeza_sutura;
        $muestras->brix                      = $request->brix;
        $muestras->save();


        return back()
            ->with('Update-registro', 'ok');

    }









    //DELETE
    public function Delete($id)
    {

        $firmezas = CarozosRecepcionFirmeza::find($id);
        $firmezas->delete();

        return back()
            ->with('Delete-toats', 'ok');
    }



}
