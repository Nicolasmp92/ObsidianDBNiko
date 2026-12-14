<?php

namespace App\Http\Controllers\Extras;

use App\Http\Controllers\Controller;
use App\Models\Temporadas\RangosTemporada;
use App\Models\Temporadas\UsoTemporada;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TemporadasController extends Controller
{


    public function __construct()
    {

        $this->middleware('auth');

    }



     //INICIO TEMPORADAS
     public function Index()
     {

         $usoTemporada         = UsoTemporada::find(1);
         $rangoTemporada       = RangosTemporada::orderBy('id', 'desc')->paginate(10);



         return view('Temporadas.Index')
             ->with('usoTemporada', $usoTemporada)
             ->with('rangoTemporada', $rangoTemporada);

     }






     //GUARDAR TEMPORADAS
     public function Save(Request $request)
     {

         $year_1 = Carbon::createFromDate($request->fecha_inicio);
         $year_2 = Carbon::createFromDate($request->fecha_termino);



         $temporadas = new RangosTemporada();

         $temporadas->temporada                  = $year_1->format('Y').'/'.$year_2->format('Y');
         $temporadas->fecha_inicio               = $request->fecha_inicio;
         $temporadas->fecha_termino              = $request->fecha_termino;
         $temporadas->save();




         return back()
             ->with('Guardar-registro', 'ok');

     }







     //ACTUALIZAR TEMPORADA
     public function Update(Request $request)
     {

         $temporada = RangosTemporada::find($request->temporada);

         $usos      = UsoTemporada::find(1);
         $usos->temporada           = $temporada->temporada;
         $usos->fecha_inicio        = $temporada->fecha_inicio;
         $usos->fecha_termino       = $temporada->fecha_termino;
         $usos->save();



         return back()
             ->with('Update-registro', 'ok');

     }








     //ELIMINAR TEMPORADA
     public function Delete($id)
     {

         $temporadas = RangosTemporada::find($id);
         $temporadas->delete();


         return back()
             ->with('Delete-registro', 'ok');

     }





}
