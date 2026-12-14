<?php

namespace App\Http\Controllers\Operarios;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function __construct()

    {

        $this->middleware('auth');

    }




    //HOME OPERARIOS
    public function Index()
    {



        return view('Operarios.Home');
    }




}
