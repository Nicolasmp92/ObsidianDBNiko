<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME DE SELLADOS</title>
    {{-- <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'> --}}

    @php
        use App\Models\ControlPesos\ControlPesoMuestra;
    @endphp


    <style>
        .negrita{
            font-weight: 700;
        }
        /* .text-input {
            font-family: 'Poppins';
            font-size: 11px;
            color: black;
        } */

        *{
            font-family: 'sans-serif';
        }

        .page_break {
            page-break-before: always;
        }

        .text-1{
            font-size: 10px
        }

        .no-wrap {
            white-space: nowrap;
        }

        .row-1 {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        grid-gap: 10px;
        }

        .row-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        grid-gap: 10px;
        }

        .row-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-gap: 10px;
        }

        .row-4 {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-gap: 10px;
        }

        .col-1 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 100%;
            }

        .col-2 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 50%;
            }

        .col-3 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 30%;
            }

        .col-4 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 25%;
            }

        .col-5 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 20%;
            }

        .col-6 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 50%;
            }

        .col-7 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 70%;
            }

        .wrap2 {
            width:100%;
            white-space: pre-wrap;      /* CSS3 */
            white-space: -moz-pre-wrap; /* Firefox */
            white-space: -pre-wrap;     /* Opera <7 */
            white-space: -o-pre-wrap;   /* Opera 7 */
            word-wrap: break-word;      /* IE */
            }

        .container-flex{
            display: flex;
            flex-wrap: wrap;
            }

        .progress {
            height: 35px;
            width: 100%;
            border: 1px solid #428bca;
            border-radius: 5px;
            background-color: #e6f3fa;
            margin-bottom: 15px;
            }

        .progress-bar {
            height: 100%;
            background: #428bca;
            display: flex;
            align-items: center;
            transition: width 0.25s;
            border-radius: 5px;
            }

        .progress-bar-text {
            margin-left: 10px;
            font-weight: bold;
            color: #cce7f5;
            }


            .base-dk {
                /* border: 1px dashed black; */
                display: inline-block;
                width: 200px;
                margin-top: 15px;
            }

            /*Tablas*/
            .table { border-collapse: collapse; margin: 0px 0; font-size: 1em; font-family: sans-serif; max-width: 100%;  box-shadow: 0 0 20px rgba(0, 0, 0, 0.15); }

            .table thead tr { background-color: white; color: black; text-align: middle; width: auto;}

            .table th, .table td { padding: 6px 6px; width: auto; overflow: auto;}

            .table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .styled-table tbody tr:last-of-type { border-bottom: 2px solid #009879; }
     </style>
  </head>


  <body style="background-color: white" class="wrap2">

     <!--header-->
     <section>
        <div class="row-2">
            <div style="margin-top: 10px" class="col-3">
                <img  style="width: 120px; height: 75px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>
            <div style="text-align: center" class="col-3">
                <div style="font-size: 12px; margin-top: 20px"><b>INFORME CONTROL DE PESOS</b></div>
            </div>
            <div style="text-align: right" class="col-3">
                <div style="margin-top: 10px">
                    <div style="font-size: 12px"><b>{{ Str::upper($controlPesos->Especie->nombre) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ Str::upper($controlPesos->planta) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ Str::upper($controlPesos->Exportadora->nombre) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>FECHA: {{ $controlPesos->fecha->format('d-m-Y') }}</b></div>
                </div>
            </div>
        </div>
    </section>



    <!--Nota e Información-->
    <section style="margin-top: 140px">
        <div style="padding: 10px; border: 1px solid #666666; height: 230px;" class="row-2">
            <!--Nota Inspección y % por Nota-->
            <div class="col-2">
                <div class="text-1">
                    <div style="font-size: 11px; text-align: center; margin-top:10px;"><b>% PESOS SOBRE O BAJO PESO MIN</b></div>
                    <div class="row-2">
                        <div style="margin-top: 10px; text-align: center">
                            <img style="height: 150px" src="https://quickchart.io/chart?c={type:'bar',data:{labels:['',''],datasets:[{label:'',data:[{{$PorcentSobrePeso}},{{$PorcentBajoPeso}}],backgroundColor:['rgba(0,102,0)','rgba(228,130,01)']}]}}">
                        </div>

                        <div style="margin-top: 10px; text-align: center">
                           <span><b style="color:rgba(0,102,0); font-size:12px">SOBRE MIN: {{ number_format($PorcentSobrePeso, 1) }}%</b></span>
                           <span><b style="padding-left: 60px; color:rgba(228,130,01); font-size:12px">BAJO MIN: {{ number_format($PorcentBajoPeso, 1) }}%</b></span>
                        </div>
                    </div>
                </div>
            </div>

            <!--Información General-->
            <div class="col-2">
                <div style="margin-top:10px; padding:left:10px; font-size: 11px" class="text-1">
                    <div><span>FECHA:</span> <span><b>{{ $controlPesos->fecha->format('d-m-Y') }}</b></span></div>
                    <div style="padding-top: 12px"><span>TURNO:</span> <span><b>{{ $controlPesos->turno }}</b></span></div>
                    <div style="padding-top: 12px"><span>ESPECIE:</span> <span><b>{{ $controlPesos->especie }}</b></span></div>
                    <div style="padding-top: 12px"><span>EXPORTADOR:</span> <span><b>{{ $controlPesos->exportadora }}</b></span></div>
                    <div style="padding-top: 12px"><span>PLANTA:</span> <span><b>{{ $controlPesos->planta }}</b></span></div>
                </div>
            </div>
        </div>
    </section>
    <br>

     <!--PESOS POR EMBALAJE-->
     <section>
        <h4><b style="font-size: 11px">% EMBALAJES SOBRE O BAJO PESO MIN</b></h4>
        <div style="background-color: #666666; height:1px; margin-top:-15px"></div>
        <br>
        <br>

        <table style="width: 100%;"  class="table">
            <tbody style="font-size: 10px; color: black; text-align: center;">
                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                    <tr>
                        <th style="width: 25%">EMBALAJE</th>
                        <th style="width: 25%">PESO STD (Grs)</th>
                        <th style="width: 25%">TARA</th>
                        <th style="width: 25%">% SOBRE MIN</th>
                        <th style="width: 25%">% BAJO MIN</th>
                    </tr>
                </thead>
                @foreach ($embalajesPesos as $item)

                    @php
                        $muestrasCount        = ControlPesoMuestra::where('control_peso_id', $item->control_peso_id)->where('embalaje_id', $item->id)->count();

                        $muestrasBajoPeso     = ControlPesoMuestra::where('control_peso_id', $item->control_peso_id)->where('embalaje_id', $item->id)->where('nota', 2)->count();
                        $muestrasSobrePeso    = ControlPesoMuestra::where('control_peso_id', $item->control_peso_id)->where('embalaje_id', $item->id)->where('nota', 1)->count();


                        if($muestrasCount > 0){
                            $PorcentSobrePeso    = $muestrasSobrePeso*100/$muestrasCount;
                            $PorcentBajoPeso     = $muestrasBajoPeso*100/$muestrasCount;
                        } else {
                            $PorcentSobrePeso    = 0;
                            $PorcentBajoPeso     = 0;
                        }
                    @endphp

                    <tr>
                        <td style="font-size: 10px; text-align: center"><b>{{ $item->embalaje }}</b></td>
                        <td style="font-size: 10px; text-align: center">{{ $item->peso_std }}</td>
                        <td style="font-size: 10px; text-align: center">{{ $item->tara_gramos }}</td>
                        <td style="font-size: 10px; text-align: center"><b>{{ number_format($PorcentSobrePeso, 1) }}</b></td>
                        <td style="font-size: 10px; text-align: center"><b>{{ number_format($PorcentBajoPeso, 1) }}</b></td>
                    </tr>
                @endforeach
                <tfoot>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                </tfoot>
                <br>
            </tbody>
        </table>
    </section>
    <br>


    <!--PESOS POR EMBALAJE-->
    <section>
        <h4><b style="font-size: 11px">MUESTRAS INSPECCION</b></h4>

        <table style="width: 100%;"  class="table">
            <tbody style="font-size: 10px; color: black; text-align: center;">
                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                    <tr>
                        <th>EMBALAJE</th>
                        <th>TARA GRS</th>
                        <th>HORA</th>
                        <th>NETO GRS</th>
                        <th>NETO KG</th>
                        <th>BRUTO GRS</th>
                        <th>BRUTO KG</th>
                        <th>PROC</th>
                        <th>CAL</th>
                    </tr>
                </thead>
                @foreach ($muestrasTotales as $item)

                    <tr>
                        <td style="font-size: 10px; text-align: center"><b>{{ $item->embalaje }}</b></td>
                        <td style="font-size: 10px; text-align: center">{{ $item->tara_gramos }}</td>
                        <td style="font-size: 10px; text-align: center">{{ $item->hora }}</td>
                        @if ($item->nota == 1)
                            <td style="font-size: 10px; text-align: center">{{ number_format($item->peso_neto_gramos) }}</td>
                            <td style="font-size: 10px; text-align: center">{{ $item->peso_neto_kg }}</td>
                            <td style="font-size: 10px; text-align: center">{{ number_format($item->peso_bruto_gramos) }}</td>
                            <td style="font-size: 10px; text-align: center">{{ $item->peso_bruto_kg }}</td>
                            @else
                            <td style="font-size: 10px; text-align: center; color:red"><b>{{ number_format($item->peso_neto_gramos) }}</b></td>
                            <td style="font-size: 10px; text-align: center; color:red"><b>{{ $item->peso_neto_kg }}</b></td>
                            <td style="font-size: 10px; text-align: center; color:red"><b>{{ number_format($item->peso_bruto_gramos) }}</b></td>
                            <td style="font-size: 10px; text-align: center; color:red"><b>{{ $item->peso_bruto_kg }}</b></td>
                        @endif

                        <td style="font-size: 10px; text-align: center">{{ $item->proceso }}</td>
                        <td style="font-size: 10px; text-align: center">{{ $item->calibre }}</td>
                    </tr>
                @endforeach
                <tfoot>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                    <th style="border-top: 1px solid #dddddd;"></th>
                </tfoot>
                <br>
            </tbody>
        </table>
    </section>
    <br>



    <!--EFECTIVIDAD SE SELLADO POR EMBALAJE-->
    {{-- <section class="page_break">
        <div>
            <h4><b style="font-size: 11px">EFECTIVIDAD DE SELLADO POR EMBALAJE </b></h4>
            <div style="background-color: #666666; height:1px; margin-top:-15px"></div>
        </div>
        <br>

        @foreach ($embalajesSellado as $item)

            @php
                    $muestrasCount        = SelladoBolsaMuestra::where('sellado_id', $item->sellado_id)->where('embalaje_id', $item->id)->count();
                    $muestrasBueno        = SelladoBolsaMuestra::where('sellado_id', $item->sellado_id)->where('embalaje_id', $item->id)->where('calificacion', 'BUENO')->count();
                    $muestrasMalo         = SelladoBolsaMuestra::where('sellado_id', $item->sellado_id)->where('embalaje_id', $item->id)->where('calificacion', 'MALO')->count();

                    if($muestrasCount > 0){
                        $PorcentBueno = $muestrasBueno*100/$muestrasCount;
                        $PorcentMalo  = $muestrasMalo*100/$muestrasCount;
                    } else {
                        $PorcentBueno = 0;
                        $PorcentMalo  = 0;
                    }
            @endphp

            <section>
                <div class="row-2">
                    <div class="col-2">
                        <div class="text-1">
                            <div class="row-1">
                                <div><span>NOMBRE:</span> <span><b>{{ $item->embalaje }}</b></span></div>
                                <div style="padding-top: 12px"><span>TIPO TRANSPORTE:</span> <span><b>{{ $item->tipo_transporte }}</b></span></div>
                            </div>

                        </div>
                    </div>

                    <div class="col-2">
                        <div style="padding-left:20px; padding-right:20px" class="text-1">
                            <div class="row-1">
                                <table style="width: 100%"  class="table">
                                    <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                        <tr style="border-bottom: 1px solid black">
                                            <th style="width: 25%">CALIFICACION</th>
                                            <th style="width: 25%">%</th>
                                            <th style="width: 50%"></th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 11px; color: black; text-align: center;">
                                        <tr>
                                            <td style="font-size: 9px">BUENO</td>
                                            <td style="font-size: 9px">{{ number_format($PorcentBueno, 1) }}</td>
                                            <td style="font-size: 9px">
                                                <img style="height: 13px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorcentBueno)}}],backgroundColor:['rgba(0,102,0)']},],},}" width="80%">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 9px">MALO</td>
                                            <td style="font-size: 9px">{{ number_format($PorcentMalo, 1) }}</td>
                                            <td style="font-size: 9px">
                                                <img style="height: 13px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorcentMalo)}}],backgroundColor:['rgba(228,130,01)']},],},}" width="80%">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
        @endforeach
    </section> --}}


     <!--EFECTIVIDAD SE SELLADO POR EMBALAJE-->
     {{-- @if ($imagenesCount > 0)
        <section class="page_break">
            <div>
                <h4><b style="font-size: 11px">IMAGENES EN INSPECCION </b></h4>
                <div style="background-color: #666666; height:1px; margin-top:-15px"></div>
            </div>
            <br>
            <br>

            @foreach ($imagenes as $item)
                <div style="text-align: center"  class="base-dk">
                    <div style="font-size: 8px; margin-bottom: 10px"><b>{{ $item->descripcion }} | {{ $item->Embalaje->embalaje }}</b></div>
                    <img style="width: 90%" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt="">
                </div>
            @endforeach
        </section>
    @endif --}}

  </body>
</html>
