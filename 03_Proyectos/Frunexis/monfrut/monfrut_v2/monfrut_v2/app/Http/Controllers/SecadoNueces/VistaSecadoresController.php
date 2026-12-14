<?php

namespace App\Http\Controllers\SecadoNueces;

use App\Http\Controllers\Controller;
use App\Models\SecadoNueces\Control\ControlHumedad;
use App\Models\SecadoNueces\Control\ControlHumedadMuestra;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;





class VistaSecadoresController extends Controller
{



    public function __construct()
    {

        $this->middleware('auth');

    }




    //INDEX
    public function Index()
    {

        //Temporada
        $temporada          = UsoTemporada::find(1);
        $fromDate           = $temporada->fecha_inicio;
        $toDate             = $temporada->fecha_termino;

        // Configurar la zona horaria
        date_default_timezone_set('America/Santiago');

        $fecha              =  Carbon::now();
        $fechaFormat        =  $fecha->format('Y-m-d');
        $horaActual         =  now()->isoFormat('HH:mm');

        $fechaTime          = $fechaFormat.' '.$horaActual;


        $muestrasActivas = ControlHumedadMuestra::whereBetween('fecha_inicio', [$fromDate, $toDate])->where('estado', 'Activo')->count();


        $secadores       = ControlHumedad::whereBetween('fecha_inicio', [$fromDate, $toDate])->where('estado', 'Activo')->get();


        return view('SecadoNueces.VistaSecadores.Index')
            ->with('secadores', $secadores)
            ->with('fromDate', $fromDate)
            ->with('toDate', $toDate)
            ->with('fecha', $fecha)
            ->with('horaActual', $horaActual)
            ->with('fechaTime', $fechaTime);





    }







    public function ShowData(Request $request)
    {


        $muestrasData = $request->registro;

        if($muestrasData == 'Nuevo Registro'){

                return response()->json([
                    'status'=> 200,
                ]);

        } else {
            return response()->json([
                'status'=> 300,
            ]);
        }




        // return response()->json([
        //     'muestrasData'       => $muestrasData,
        // ]);


        // return response()->json($muestrasData);

    }







}
