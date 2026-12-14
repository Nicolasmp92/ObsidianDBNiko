<?php

namespace App\Http\Controllers\Aplicadores;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{


    public function __construct()
    {
        $this->middleware('auth');
    }





    //HOME
    public function Home()
    {



        return view('Aplicadores.Home');
    }





}
