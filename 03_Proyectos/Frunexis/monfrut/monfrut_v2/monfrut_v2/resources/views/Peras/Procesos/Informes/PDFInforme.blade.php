<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME PROCESOS DE {{ $procesos->especie }}</title>
    {{-- <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'> --}}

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

        @page {
            margin-left: 0.5cm;
            margin-right: 0.5cm;
            margin-top: 0.5cm;
            margin-bottom: 0.5cm;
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
                width: 230px;
                margin-top: 15px;
            }


            /*Tablas*/
            .table { border-collapse: collapse; margin: 0px 0; font-size: 1em; font-family: sans-serif; max-width: 100%;  box-shadow: 0 0 20px rgba(0, 0, 0, 0.15); }

            .table thead tr { background-color: white; color: black; text-align: middle; width: auto;}

            .table th, .table td { padding: 5px 5px; width: auto; overflow: auto;}

            .table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .styled-table tbody tr:last-of-type { border-bottom: 2px solid #009879; }
     </style>

  </head>




  <body style="background-color: white" class="wrap2">

    <!--header-->
    <section>
        <div class="row-2">
            <div class="col-3">
                <img  style="width: 130px; height: 70px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>

            <div style="text-align: center" class="col-3">
                <div style="font-size: 12px"><b>INFORME DE PROCESOS</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="font-size: 12px"><b>{{ Str::upper($procesos->especie) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ Str::upper($procesos->exportadora) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $procesos->productor }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $procesos->variedad }}</b></div>
                    <div style="margin-top: 5px" class="text-1">Fecha Informe:  <b>{{ $fecha->format('d-m-Y') }}</b></div>
                </div>
            </div>
        </div>
    </section>




    <!--Nota e Información-->
    <section style="margin-top: 120px">
        <div style="padding: 10px; border: 1px solid #666666; height: 245px;" class="row-2">

            <!--Nota Inspección y % por Nota-->
            <div class="col-4">
                <div class="text-1">
                    <div style="font-size: 11px; text-align: center; margin-top:10px;"><b>NOTA INSPECCION</b></div>
                    <div style="margin-top:10px; display: flex; text-align: center;" class="row-2">
                            <span>
                                @if ($embalajeSelect->nota_calidad == 'A')
                                    <span style="font-size: 45px; color: #007000">{{ $embalajeSelect->nota_calidad }}</span>
                                    @elseif ($embalajeSelect->nota_calidad == 'B')
                                    <span style="font-size: 45px; color: #f6d547">{{ $embalajeSelect->nota_calidad }}</span>
                                    @elseif ($embalajeSelect->nota_calidad == 'C')
                                    <span style="font-size: 45px; color: #de5c1c">{{ $embalajeSelect->nota_calidad }}</span>
                                    @elseif ($embalajeSelect->nota_calidad == '' || $embalajeSelect->nota_calidad == NULL)
                                    <span style="font-size: 45px; color: #007000">A</span>
                               @endif
                            </span>

                            <span style="margin-left: 10px">
                                @if ($embalajeSelect->nota_condicion == '1')
                                    <span style="font-size: 45px; color: #007000">{{ $embalajeSelect->nota_condicion }}</span>
                                    @elseif($embalajeSelect->nota_condicion == '2')
                                    <span style="font-size: 45px; color: #f6d547">{{ $embalajeSelect->nota_condicion }}</span>
                                    @elseif($embalajeSelect->nota_condicion == '3')
                                    <span style="font-size: 45px; color: #de5c1c">{{ $embalajeSelect->nota_condicion }}</span>
                                    @elseif($embalajeSelect->nota_condicion == '' || $embalajeSelect->nota_condicion == NULL)
                                    <span style="font-size: 45px; color: #007000">1</span>
                                @endif
                            </span>
                    </div>
                    <div style="display: flex; text-align: center;" class="row-2">
                        <span style="font-size: 8px; color:#6c757d">CALIDAD</span>
                        <span style="font-size: 8px; color:#6c757d; margin-left: 10px">CONDICION</span>
                    </div>
                    <br>
                    <div style="display: flex; text-align: center;" class="row-2">
                        <div><span style="font-size: 11px; color:black">{{ $embalajeSelect->embalaje }} | {{ $embalajeSelect->categoria }} @if($embalajeSelect->posee_plu == 'SI') | PLU: {{ $embalajeSelect->numero_plu }} @endif</span></div>
                        <div><span style="font-size: 8px; color:#6c757d">EMBALAJE</span></div>
                    </div>
                    <br>

                    <div style="text-align: left; text-align: center; margin-top:5px" class="row-1">
                        <div><span style="font-size: 9px; color:black">BRIX MIN: <b>{{ number_format($BrixAvgMin, 1) }}</b></span></div>
                        <div style="margin-top:3px"><span style="font-size: 9px; color:black;">BRIX MAX: <b>{{ number_format($BrixAvgMax, 1) }}</b></span></div>
                        <div style="margin-top:3px"><span style="font-size: 9px; color:black;">BRIX AVG: <b>{{ number_format($BrixAvg, 1) }}</b></span></div>
                        <br>
                        <div><span style="font-size: 9px; color:black">PSI MIN: <b>{{ number_format($PSIMin, 1) }}</b></span></div>
                        <div style="margin-top:3px"><span style="font-size: 9px; color:black;">PSI MAX: <b>{{ number_format($PSIMax, 1) }}</b></span></div>
                        <div style="margin-top:3px"><span style="font-size: 9px; color:black;">PSI AVG: <b>{{ number_format($PSIAvg, 1) }}</b></span></div>
                    </div>
                </div>
            </div>

            <!--Información General-->
            <div class="col-3">
                <div style="font-size: 11px; padding:left:10px"><b>INFORMACION GENERAL</b></div>
                <div style="border: 1px solid #f4f4f4; padding:left:10px;"></div>

                <div style="margin-top:20px; padding:left:10px" class="text-1">
                    <div>
                        <div>N° PROCESO:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->proceso }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>CODIGO:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->codigo }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>PRODUCTOR:</div>
                        <div style="font-size: 10px"><b>{{ Str::limit($procesos->productor, 25) }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>EXPORTADOR:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->exportadora }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>EMBALAJE:</div>
                        <div style="font-size: 10px"><b>{{ $embalajeSelect->embalaje }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>TEMPORADA:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->temporada }}</b></div>
                    </div>
                </div>
            </div>

            <div class="col-3">
                <div style="margin-top:37px; padding:left:10px" class="text-1">
                    <div>
                        <div>ESPECIE:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->especie }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>VARIEDAD:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->variedad }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>FECHA PROCESO:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->fecha_proceso->format('d-m-Y') }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>PLANTA:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->planta }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>INSPECTOR:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->inspector }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>TURNO:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->turno }}</b></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>


    <!--DEFECTOS DE CALIDAD-->
    <section>
        <div class="row-2">

            <div class="col-1">
                <div class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>DEFECTOS DE CALIDAD</b></h4>
                    </div>
                </div>
            </div>
        </div>
        <br>


        <div style="margin-top: 25px; text-align: center" class="row-1">

            @if ($SumaDefectosCalidad > 0)
                @foreach ($QualityCriticalPoints as $defect=>$porcent)
                    @if ($porcent == 0.0)
                    @else
                    <div class="col-4">
                        <div style="border: 1px solid black; border-radius:10px">
                            <div>
                                <div>
                                    <h4 style="font-size: 10px">{{ Str::upper($defect) }}</h4>
                                    <div style="font-size: 9px; margin-top:-8px">DEFECTO CALIDAD</div>
                                </div>
                                <div style="font-size: 14px; margin-top: 6px; padding-bottom: 10px"><b>{{ number_format($porcent, 1) }}%</b></div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            @else
            <div class="col-4">
                <div style="border: 1px solid black; border-radius:10px">
                    <div>
                        <div style="margin-top: 3px; font-size: 9px" class="text-1">NO SE ENCONTRARON DEFECTOS</div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
    <br>


    <!--DEFECTOS DE CONDICION-->
    <section style="margin-top: 70px">
        <div class="row-2">
            <div class="col-1">
                <div class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>DEFECTOS DE CONDICION</b></h4>
                    </div>
                </div>
            </div>
        </div>
        <br>


        <div style="margin-top: 25px; text-align: center" class="row-1">

            @if ($SumaDefectosCondicion > 0)
                @foreach ($ConditionCriticalPoints as $defect=>$porcent)
                    @if ($porcent == 0.0)
                    @else
                    <div class="col-4">
                        <div style="border: 1px solid black; border-radius:10px">
                            <div>
                                <div>
                                    <h4 style="font-size: 10px">{{ Str::upper($defect) }}</h4>
                                    <div style="font-size: 9px; margin-top:-8px">DEFECTO CONDICION</div>
                                </div>
                                <div style="font-size: 14px; margin-top: 6px; padding-bottom: 10px"><b>{{ number_format($porcent, 1) }}%</b></div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            @else
            <div class="col-4">
                <div style="border: 1px solid black; border-radius:10px">
                    <div>
                        <div style="margin-top: 3px; font-size: 9px" class="text-1">NO SE ENCONTRARON DEFECTOS</div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
    <br>


   <!--Notas porcentajes calidad y condición-->
   <section style="margin-top:80px">
        <div class="row-2">

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>CALIFICACIONES MUESTRAS | CALIDAD</b></h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 50%">Calificación</th>
                                    <th style="width: 50%">%</th>
                                    {{-- <th style="width: 50%"></th> --}}
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr>
                                    <td style="font-size: 11px; color: #007000"><b>A</b></td>
                                    <td style="font-size: 9px">{{ number_format($PorACalidad, 1) }}</td>
                                    {{-- <td style="font-size: 9px">
                                        <img style="height: 11px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorACalidad)}}],backgroundColor:['rgba(0,112,0)']},],},}" width="80%">
                                    </td> --}}
                                </tr>

                                <tr>
                                    <td style="font-size: 11px; color: #f6d547"><b>B</b></td>
                                    <td style="font-size: 9px">{{ number_format($PorBCalidad, 1) }}</td>
                                    {{-- <td style="font-size: 9px">
                                        <img style="height: 11px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorBCalidad)}}],backgroundColor:['rgba(246,213,71)']},],},}" width="80%">
                                    </td> --}}
                                </tr>

                                <tr>
                                    <td style="font-size: 11px; color: #de5c1c"><b>C</b></td>
                                    <td style="font-size: 9px">{{ number_format($PorCCalidad, 1) }}</td>
                                    {{-- <td style="font-size: 9px">
                                        <img style="height: 11px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorCCalidad)}}],backgroundColor:['rgba(222,92,28)']},],},}" width="80%">
                                    </td> --}}
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>CALIFICACIONES MUESTRAS | CONDICION</b></h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 50%">Calificación</th>
                                    <th style="width: 50%">%</th>
                                    {{-- <th style="width: 50%"></th> --}}
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr>
                                    <td style="font-size: 11px; color: #007000"><b>1</b></td>
                                    <td style="font-size: 9px">{{ number_format($PorUnoCondicion, 1) }}</td>
                                    {{-- <td style="font-size: 9px">
                                        <img style="height: 11px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorUnoCondicion)}}],backgroundColor:['rgba(0,112,0)']},],},}" width="80%">
                                    </td> --}}
                                </tr>
                                <tr>
                                    <td style="font-size: 11px; color: #f6d547"><b>2</b></td>
                                    <td style="font-size: 9px">{{ number_format($PorDosCondicion, 1) }}</td>
                                    {{-- <td style="font-size: 9px">
                                        <img style="height: 11px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorDosCondicion)}}],backgroundColor:['rgba(246,213,71)']},],},}" width="80%">
                                    </td> --}}
                                </tr>
                                <tr>
                                    <td style="font-size: 11px; color: #de5c1c"><b>3</b></td>
                                    <td style="font-size: 9px">{{ number_format($PorTresCondicion, 1) }}</td>
                                    {{-- <td style="font-size: 9px">
                                        <img style="height: 11px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorTresCondicion)}}],backgroundColor:['rgba(222,92,28)']},],},}" width="80%">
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


   <!--Notas porcentajes calidad y condición-->
   <section style="margin-top: 130px">
    <div class="row-2">

        <div class="col-2">
            <div style="padding-left:20px; padding-right:20px" class="text-1">
                <div style="display: flex;" class="row-2">
                    <h4><b>OBSERVACIONES<b></h4>
                </div>

                <div class="row-1">
                    <div style="padding:left:10px" class="text-1">
                        @if ($embalajeSelect->posee_plu == 'SI')
                        <div style="font-size:9px; margin-top:5px">SIN PLU: {{ number_format($SinPLu, 1) }} %</div>
                        @endif
                        <p>
                            @if($procesos->observaciones != '')
                                {!! $procesos->observaciones !!}
                                @else
                                SIN OBSERVACIONES
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-2">
            <div style="padding-left:20px; padding-right:20px" class="text-1">
                <div class="row-1">
                    <div style="padding:left:10px" class="text-1">
                        @foreach ($CalidadDefectos as $defect=>$porcent)
                            @if ($porcent == 0.0)
                            @else
                            <div style="font-size:9px">{{ Str::upper($defect) }}: {{ number_format($porcent, 2) }} %</div>
                            @endif
                        @endforeach

                        @foreach ($CondicionDefectos as $defect=>$porcent)
                            @if ($porcent == 0.0)
                            @else
                            <div style="font-size:9px">{{ Str::upper($defect) }}: {{ number_format($porcent, 2) }} %</div>
                            @endif
                        @endforeach


                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<br>



    <!--OBSERVACIONES-->
    {{-- <section style="margin-top: 150px">
        <div class="col-1">
            <div style="font-size: 10px; padding:left:10px"><b>OBSERVACIONES</b></div>
        </div>
        <br>
        <div class="row-2">
            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div style="font-size:9px">PUDRICIONES: {{ number_format($Pudriciones, 1) }} %</div>
                    @if ($embalajeSelect->posee_plu == 'SI')
                    <div style="font-size:9px; margin-top:5px">SIN PLU: {{ number_format($SinPLu, 1) }} %</div>
                    @endif
                    <p>
                        @if($procesos->observaciones != '')
                            {!! $procesos->observaciones !!}
                            @else
                            SIN OBSERVACIONES
                        @endif
                    </p>
                </div>
            </div>

            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div style="font-size:9px">PUDRICIONES: {{ number_format($Pudriciones, 1) }} %</div>
                    @if ($embalajeSelect->posee_plu == 'SI')
                    <div style="font-size:9px; margin-top:5px">SIN PLU: {{ number_format($SinPLu, 1) }} %</div>
                    @endif
                    <p>
                        @if($procesos->observaciones != '')
                            {!! $procesos->observaciones !!}
                            @else
                            SIN OBSERVACIONES
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section> --}}

    <!--IMAGENES-->
    @if ($imagenesCount > 0)
        <section class="page_break">
            <br>
            @foreach ($imagenes as $item)
                <div style="margin-top: 10px; text-align: center" class="base-dk">
                    <div style="font-size: 10px; margin-bottom: 5px"><b>{{ $item->descripcion }}</b></div>
                    <img style="width: 90%" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt="">
                </div>
            @endforeach
        </section>
    @endif

  </body>




</html>
