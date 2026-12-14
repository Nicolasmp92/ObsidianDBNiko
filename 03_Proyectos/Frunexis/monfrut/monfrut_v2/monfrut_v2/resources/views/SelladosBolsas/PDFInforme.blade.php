<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME DE SELLADOS</title>
    {{-- <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'> --}}

    @php
        use App\Models\SelladosBolsas\SelladoBolsaMuestra;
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
                <div style="font-size: 12px; margin-top: 20px"><b>INFORME SELLADOS DE BOLSAS</b></div>
            </div>
            <div style="text-align: right" class="col-3">
                <div style="margin-top: 10px">
                    <div style="font-size: 12px"><b>{{ Str::upper($sellados->Especie->nombre) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ Str::upper($sellados->planta) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ Str::upper($sellados->Exportadora->nombre) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>FECHA: {{ $sellados->fecha->format('d-m-Y') }}</b></div>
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
                    <div style="font-size: 11px; text-align: center; margin-top:10px;"><b>% EFECTIVIDAD GENERAL DE SELLADO</b></div>
                    <div class="row-2">
                        <div style="margin-top: 10px; text-align: center">
                            <img style="height: 150px" src="https://quickchart.io/chart?c={type:'bar',data:{labels:['',''],datasets:[{label:'',data:[{{$porcentBuenoTotales}},{{$porcentMaloTotales}}],backgroundColor:['rgba(0,102,0)','rgba(228,130,01)']}]}}">
                        </div>

                        <div style="margin-top: 10px; text-align: center">
                           <span><b style="color:rgba(0,102,0); font-size:12px">BUENO: {{ number_format($porcentBuenoTotales, 1) }}%</b></span>
                           <span><b style="padding-left: 60px; color:rgba(228,130,01); font-size:12px">MALO: {{ number_format($porcentMaloTotales, 1) }}%</b></span>
                        </div>
                    </div>
                </div>
            </div>

            <!--Información General-->
            <div class="col-2">
                <div style="margin-top:10px; padding:left:10px; font-size: 11px" class="text-1">
                    <div><span>FECHA:</span> <span><b>{{ $sellados->fecha->format('d-m-Y') }}</b></span></div>
                    <div style="padding-top: 12px"><span>TURNO:</span> <span><b>{{ $sellados->turno }}</b></span></div>
                    <div style="padding-top: 12px"><span>ESPECIE:</span> <span><b>{{ $sellados->especie }}</b></span></div>
                    <div style="padding-top: 12px"><span>EXPORTADOR:</span> <span><b>{{ $sellados->exportadora }}</b></span></div>
                    <div style="padding-top: 12px"><span>PLANTA:</span> <span><b>{{ $sellados->planta }}</b></span></div>
                </div>
            </div>
        </div>
    </section>
    <br>
    <br>
    <br>

     <!--REMDIMIENTO MAQUINAS SELLADORAS-->
     <section style="margin-top: 20px;" >
        <h4><b style="font-size: 11px">REMDIMIENTO MAQUINAS SELLADORAS </b></h4>
        <div style="background-color: #666666; height:1px; margin-top:-15px"></div>
        <br>
        <br>

        <table style="width: 100%;"  class="table">
            <tbody style="font-size: 10px; color: black; text-align: center;">
                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                    <tr>
                        <th style="width: 25%">SELLADORA</th>
                        <th style="width: 25%">N° MUESTRAS</th>
                        <th style="width: 25%">APROBADAS</th>
                        <th style="width: 25%">RECHAZADAS</th>
                        <th style="width: 25%">% APROBACION</th>
                        <th style="width: 25%">% RECHAZO</th>
                    </tr>
                </thead>
                @foreach ($maquinasSelladores as $item)

                    @php
                        $muestrasAprobadas  = SelladoBolsaMuestra::where('sellado_id', $item->sellado_id)->where('numero_selladora', $item->numero_selladora)->where('calificacion', 'BUENO')->count();
                        $muestrasRechazadas = SelladoBolsaMuestra::where('sellado_id', $item->sellado_id)->where('numero_selladora', $item->numero_selladora)->where('calificacion', 'MALO')->count();

                        if($item->total_id > 0){
                            $porcentajeAprobacion    = $muestrasAprobadas*100/$item->total_id;
                            $porcentajeRechazo       = $muestrasRechazadas*100/$item->total_id;
                        } else {
                            $porcentajeAprobacion = 0;
                            $porcentajeRechazo = 0;
                        }
                    @endphp

                    <tr>
                        <td style="font-size: 10px; text-align: center"><b>{{ $item->numero_selladora }}</b></td>
                        <td style="font-size: 10px; text-align: center">{{ $item->total_id }}</td>
                        <td style="font-size: 10px; text-align: center">{{ $muestrasAprobadas }}</td>
                        <td style="font-size: 10px; text-align: center">{{ $muestrasRechazadas }}</td>
                        <td style="font-size: 10px; text-align: center"><b>{{ number_format($porcentajeAprobacion, 1) }}</b></td>
                        <td style="font-size: 10px; text-align: center"><b>{{ number_format($porcentajeRechazo, 1) }}</b></td>
                    </tr>
                @endforeach
                <tfoot>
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

    <!--OBSERVACIONES-->
    <section style="margin-top: 20px">
        <div class="col-1">
            <div style="font-size: 10px; padding:left:10px"><b>OBSERVACIONES</b></div>
        </div>
        <br>
        <div class="row-1">
            <!--Información General-->
            <div class="col-1">
                <div style="padding:left:10px" class="text-1">
                    @if ($muestrasTotalesObservacion > 0)
                        <div><span style="font-size: 10px"><b>SE PUDIERON DETECTAR LAS SIGUIENTES FALLAS EN TUS SELLADOS:</b></span></div>
                        @foreach ($observacionesFallas as $item)
                            @php
                                if($muestrasTotales > 0){
                                    $porcentObservacionFallas = $item->total_id*100/$muestrasTotales;
                                } else {
                                    $porcentObservacionFallas = 0;
                                }
                            @endphp

                            <div style="margin-top: 5px"><span style="font-size: 10px">{{ $item->observaciones }} CON UN <b>{{ number_format($porcentObservacionFallas, 1) }} %</b> DE LAS MUESTRAS</span></div>
                        @endforeach
                    @endif

                    <p>
                        @if($sellados->observaciones != '')
                            {!! $sellados->observaciones !!}
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>



    <!--EFECTIVIDAD SE SELLADO POR EMBALAJE-->
    <section class="page_break">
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
                                            {{-- <th style="width: 50%"></th> --}}
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 11px; color: black; text-align: center;">
                                        <tr>
                                            <td style="font-size: 9px">BUENO</td>
                                            <td style="font-size: 11px"><b>{{ number_format($PorcentBueno, 1) }}</b></td>
                                            {{-- <td style="font-size: 9px">
                                                <img style="height: 13px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorcentBueno)}}],backgroundColor:['rgba(0,102,0)']},],},}" width="80%">
                                            </td> --}}
                                        </tr>
                                        <tr>
                                            <td style="font-size: 9px">MALO</td>
                                            <td style="font-size: 11px"><b>{{ number_format($PorcentMalo, 1) }}</b></td>
                                            {{-- <td style="font-size: 9px">
                                                <img style="height: 13px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorcentMalo)}}],backgroundColor:['rgba(228,130,01)']},],},}" width="80%">
                                            </td> --}}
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
    </section>


     <!--EFECTIVIDAD SE SELLADO POR EMBALAJE-->
     @if ($imagenesCount > 0)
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
    @endif

  </body>
</html>
