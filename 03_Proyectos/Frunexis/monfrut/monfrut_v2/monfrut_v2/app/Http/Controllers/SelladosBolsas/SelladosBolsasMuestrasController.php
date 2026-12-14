<?php

namespace App\Http\Controllers\SelladosBolsas;

use App\Http\Controllers\Controller;
use App\Models\SelladosBolsas\SelladoBolsa;
use App\Models\SelladosBolsas\SelladoBolsaEmbalaje;
use App\Models\SelladosBolsas\SelladoBolsaMuestra;
use Illuminate\Http\Request;
use Illuminate\Support\Str;




class SelladosBolsasMuestrasController extends Controller
{



    public function __construct()
    {
        $this->middleware('auth');
    }




    //GUARDAR
    public function Save(Request $request, $id)
    {

        $sellados           = SelladoBolsa::find($id);
        $embalajeSelect     = SelladoBolsaEmbalaje::find($request->embalaje_id);

        $muestras = new SelladoBolsaMuestra();
        $muestras->fecha                     = $sellados->fecha;
        $muestras->turno                     = $sellados->turno;
        $muestras->especie                   = $sellados->especie;
        $muestras->especie_id                = $sellados->especie_id;
        $muestras->exportadora               = $sellados->exportadora;
        $muestras->exportadora_id            = $sellados->exportadora_id;
        $muestras->planta                    = $sellados->planta;

        $muestras->embalaje                  = $embalajeSelect->embalaje;
        $muestras->embalaje_id               = $embalajeSelect->id;
        $muestras->etiqueta                  = $embalajeSelect->etiqueta;
        $muestras->peso_std                  = $embalajeSelect->peso_std;
        $muestras->tipo_transporte           = $embalajeSelect->tipo_transporte;

        $muestras->hora                      = $request->hora;
        $muestras->numero_selladora          = $request->numero_selladora;
        $muestras->calificacion              = $request->calificacion;
        $muestras->observaciones             = Str::upper($request->observaciones);

        $muestras->numero                    = $embalajeSelect->numero;
        $muestras->sellado_id                = $sellados->id;
        $muestras->save();

        return response()->json([
            'status'=>200,
        ]);


    }





    //SHOW MUESTRAS
    public function ShowMuestras($id, $num)
    {

        $sellados             = SelladoBolsa::find($id);
        $embalajeSelect       = SelladoBolsaEmbalaje::find($num);
        $muestrasList         = SelladoBolsaMuestra::orderBy('id', 'Desc')->where('sellado_id', $sellados->id)->where('embalaje_id', $embalajeSelect->id)->get();

        $muestrasCount        = SelladoBolsaMuestra::where('sellado_id', $sellados->id)->where('embalaje_id', $embalajeSelect->id)->count();
        $muestrasBueno        = SelladoBolsaMuestra::where('sellado_id', $sellados->id)->where('embalaje_id', $embalajeSelect->id)->where('calificacion', 'BUENO')->count();
        $muestrasMalo         = SelladoBolsaMuestra::where('sellado_id', $sellados->id)->where('embalaje_id', $embalajeSelect->id)->where('calificacion', 'MALO')->count();

        if($muestrasCount > 0){
            $PorcentBueno = $muestrasBueno*100/$muestrasCount;
            $PorcentMalo  = $muestrasMalo*100/$muestrasCount;
        } else {
            $PorcentBueno = 0;
            $PorcentMalo  = 0;
        }




        return response()->json([
            'muestrasList'             => $muestrasList,
            'PorcentBueno'             => $PorcentBueno,
            'PorcentMalo'              => $PorcentMalo,
        ]);


    }







    //ELIMINAR
    public function DeleteMuestras($id, $num)
    {

        $muestras               = SelladoBolsaMuestra::find($id);
        $sellados               = SelladoBolsa::find($muestras->sellado_id);
        $embalajeSelect         = SelladoBolsaEmbalaje::where('sellado_id', $sellados->id)->where('numero', $num)->first();



        $muestras->delete();



        return response()->json([
            'status'=>200,
        ]);


    }














}
