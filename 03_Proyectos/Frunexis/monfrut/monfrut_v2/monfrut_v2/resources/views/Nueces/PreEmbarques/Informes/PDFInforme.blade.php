<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PRE-SHIPMENT REPORT OF WALNUTS</title>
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


        .page_break {
            page-break-before: always;
        }

        @page {
            margin-left: 0.5cm;
            margin-right: 0.5cm;
            margin-top: 0.5cm;
            margin-bottom: 0.5cm;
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

            .col-40 {
            padding-right: 2px;
            padding-bottom: 2px;
            padding-top: 2px;
            padding-left: 2px;
            display: inline;
            float: left;
            width: 40%;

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
                width: 250px;
                margin-top: 10px;
            }


            .column {
                display: inline-block;
                width: 49%;
                vertical-align: top;
            }


            /*Tablas*/
            .table { border-collapse: collapse; margin: 0px 0; font-size: 1em; font-family: sans-serif; max-width: 100%;  box-shadow: 0 0 20px rgba(0, 0, 0, 0.15); }

            .table thead tr { background-color: white; color: black; text-align: middle; width: auto;}

            .table th, .table td { padding: 3px 3px; width: auto; overflow: auto;}

            .table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .styled-table tbody tr:last-of-type { border-bottom: 2px solid #009879; }
     </style>

  </head>



  <body style="background-color: white" class="wrap2">

    <!--header-->
    <section>
        <div class="row-2">
            <div class="col-3">
                <img  style="width: 110px; height: 65px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>

            <div style="text-align: center" class="col-3">
                <div style="font-size: 13px"><b>QUALITY REPORT OF WALNUTS</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="font-size: 14px"><b>WALNUTS</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ Str::upper($preEmbarques->exportadora) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $preEmbarques->variedad }}</b></div>
                    <div style="margin-top: 5px" class="text-1">Inspection Date:  <b>{{ $preEmbarques->fecha->format('Y-m-d') }}</b></div>
                </div>
            </div>
        </div>
    </section>




    <!--Exportable e Información-->
    <section style="margin-top: 120px">
        <div style="padding: 10px; border: 1px solid #666666; height: 250px;" class="row-2">

            <!--Nota Inspección y % por Nota-->
            <div class="col-40">
                <div class="text-1">
                    <div style="display: flex; text-align: center;" class="row-2">
                        <div>
                            <div style="font-size: 16px"><b>% CRACKING OUT YIELD</b></div>
                            <div style="margin-top: 10px; font-size:25px"><b>{{ number_format($muestraFisrt->rendimiento_porcent, 1) }} %</b></div>
                        </div>
                        <br>

                        {{-- <div style="margin-top: 5px">
                            <div class="column">
                                @if ($muestraFisrt->nota_externos == 'A')
                                    <div style="color: #006600; font-size: 30px;"><b style="margin-left: 5px">{{ $muestraFisrt->nota_externos }}</b></div>
                                    @elseif($muestraFisrt->nota_externos == 'B')
                                    <div style="color: #f7d547; font-size: 30px;"><b style="margin-left: 5px">{{ $muestraFisrt->nota_externos }}</b></div>
                                    @elseif($muestraFisrt->nota_externos == 'C')
                                    <div style="color: #962a33; font-size: 30px;"><b style="margin-left: 5px">{{ $muestraFisrt->nota_externos }}</b></div>
                                @endif
                                <div style="margin-top: 10px">EXTERNAL SCORE</div>
                            </div>

                            <div class="column">
                                 @if ($muestraFisrt->nota_internos == '1')
                                    <div style="color: #006600; font-size: 30px;"><b style="margin-left: 5px">{{ $muestraFisrt->nota_internos }}</b></div>
                                    @elseif($muestraFisrt->nota_internos == '2')
                                    <div style="color: #f7d547; font-size: 30px;"><b style="margin-left: 5px">{{ $muestraFisrt->nota_internos }}</b></div>
                                    @elseif($muestraFisrt->nota_internos == '3')
                                    <div style="color: #962a33; font-size: 30px;"><b style="margin-left: 5px">{{ $muestraFisrt->nota_internos }}</b></div>
                                @endif
                                <div style="margin-top: 10px">INTERNAL SCORE</div>
                            </div>
                        </div> --}}
                        <br>

                        <div style="font-size: 18px; margin-top: 15px"><b>KERNEL MOISTURE: @if($muestraFisrt->humedad_1 != null) {{ number_format($muestraFisrt->humedad_1, 1) }} %@endif</b></div>
                        <div style="margin-top: 5px; font-size: 14px">MAX 5%</div>
                    </div>
                </div>
            </div>

            <!--Información General-->
            <div class="col-3">
                <div style="font-size: 10px; padding:left:10px">GENERAL INFORMATION</div>
                <div style="border: 1px solid #f4f4f4; padding:left:10px;"></div>

                <div style="margin-top:10px; padding:left:10px" class="text-1">
                    <div>
                        <div>EXPORTER:</div>
                        <div style="font-size: 10px"><b>{{ $preEmbarques->exportadora }}</b></div>
                    </div>
                    <div style="margin-top: 15px">
                        <div>ORDER #:</div>
                        <div style="font-size: 10px"><b>{{ $preEmbarques->orden }}</b></div>
                    </div>
                    <div style="margin-top: 15px">
                        <div>SPECIE:</div>
                        <div style="font-size: 10px"><b>WALNUTS</b></div>
                    </div>
                    <div style="margin-top: 15px">
                        <div>VARIETY:</div>
                        <div style="font-size: 10px"><b>{{ $preEmbarques->variedad }}</b></div>
                    </div>
                    <div style="margin-top: 15px">
                        <div>NUMBER CONTAINER:</div>
                        <div style="font-size: 10px"><b>{{ $preEmbarques->contenedor }}</b></div>
                    </div>
                </div>
            </div>

             <div class="col-3">
                <div style="font-size: 10px; padding:left:10px"></div>
                {{-- <div style="border: 1px solid #f4f4f4; padding:left:10px;"></div> --}}

                <div style="margin-top:21px; padding:left:10px" class="text-1">
                    <div>
                        <div>DISPATCH DATE:</div>
                        <div style="font-size: 10px"><b>@if($preEmbarques->fecha_despacho != "") {{ $preEmbarques->fecha_despacho->format('Y-m-d') }} @endif</b></div>
                    </div>
                    <div style="margin-top: 15px">
                        <div>VESSEL:</div>
                        <div style="font-size: 10px"><b>{{ $preEmbarques->nave }}</b></div>
                    </div>
                    <div style="margin-top: 15px">
                        <div>RESPONSABLE:</div>
                        <div style="font-size: 10px"><b>{{ $preEmbarques->responsable }}</b></div>
                    </div>
                     <div style="margin-top: 15px">
                        <div>VERIFICATION:</div>
                        <div style="font-size: 10px"><b>{{ $preEmbarques->verificacion }}</b></div>
                    </div>
                     <div style="margin-top: 15px">
                        <div>STORAGE:</div>
                        <div style="font-size: 10px"><b>{{ $preEmbarques->planta }}</b></div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!--DEFECTOS EXTERNOS-->
    <section>
        <div class="row-2">

            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>EXTERNAL ANALYSIS</b></h4>
                    </div>
                </div>
            </div>
        </div>
        <br>


        <div style="margin-top: 25px; text-align: center" class="row-1">

            @if ($ExternosSumaDefectos > 0)
                @foreach ($ExternosCriticalPoints as $defect=>$porcent)
                    @if ($porcent == 0.0)
                    @else
                    <div class="col-4">
                        <div style="border: 1px solid black; border-radius:10px">
                            <div>
                                  @foreach ($nombreInglesExternos as $defect_2=>$defectoIngles)
                                    @if($defect_2 == $defect)
                                        <div><h4 style="font-size: 10px">{{ Str::upper($defectoIngles) }}</h4></div>
                                    @endif
                                @endforeach


                               {{-- <div style="margin-top: 3px; font-size: 9px" class="text-1">EXTERNAL DEFECT</div> --}}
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
                        <div style="margin-top: 3px; font-size: 9px" class="text-1">NO DEFECTS WERE FOUND</div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
    <br>



    <!--DEFECTOS INTERNOS-->
    <section style="margin-top: 60px">
        <div class="row-2">

            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>INTERNAL ANALYSIS</b></h4>
                    </div>
                </div>
            </div>
        </div>
        <br>


        <div style="margin-top: 25px; text-align: center" class="row-1">

            @if ($InternosSumaDefectos > 0)
                @foreach ($InternosCriticalPoints as $defect=>$porcent)
                    @if ($porcent == 0.0)
                    @else
                    <div class="col-4">
                        <div style="border: 1px solid black; border-radius:10px">
                            <div>
                                 @foreach ($nombreInglesInternos as $defect_2=>$defectoIngles)
                                    @if($defect_2 == $defect)
                                        <div><h4 style="font-size: 10px">{{ Str::upper($defectoIngles) }}</h4></div>
                                   @endif
                               @endforeach

                               {{-- <div style="margin-top: 3px; font-size: 9px" class="text-1">INTERNAL DEFECT</div> --}}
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
                        <div style="margin-top: 3px; font-size: 9px" class="text-1">NO DEFECTS WERE FOUND</div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </section>
    <br>

     <!--DEFECTOS-->
     <section style="margin-top: 80px">
        <div class="row-1">

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>EXTERNAL DEFECT</h4>
                    </div>

                    <div class="row-2">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 80%; font-size:9px">NAME DEFECT</th>
                                    <th style="width: 20%">%</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                               @foreach ($ExternosDefectos as $defect=>$porcent)
                               @if ($porcent > 0)
                                    @foreach ($nombreInglesExternos as $defect_2=>$defectoIngles)
                                        @if($defect_2 == $defect)
                                            <tr>
                                                <td style="font-size: 9px">{{ Str::upper($defectoIngles) }}</td>
                                                <td style="font-size: 9px"><b>{{ number_format($porcent, 2) }}</b></td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endif
                               @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>INTERNAL DEFECT</h4>
                    </div>

                    <div class="row-2">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 80%; font-size:9px">NAME DEFECT</th>
                                    <th style="width: 20%">%</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                               @foreach ($InternosDefectos as $defect=>$porcent)
                               @if ($porcent > 0)
                                    @foreach ($nombreInglesInternos as $defect_2=>$defectoIngles)
                                        @if($defect_2 == $defect)
                                            <tr>
                                                <td style="font-size: 9px">{{ Str::upper($defectoIngles) }}</td>
                                                <td style="font-size: 9px"><b>{{ number_format($porcent, 2) }}</b></td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endif
                               @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <br>






    <!--CALIBRES / COLORES-->
    <section class="page_break">
       <div class="row-2">

            <div class="col-2">
                <div class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>COLOR DISTRIBUTION</h4>
                    </div>

                    <img style="width: 100%" src="{{ $quickChartUrlColores }}">
                </div>
            </div>

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>SEED COLOR DATA</h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 70%">NAME</th>
                                    <th style="width: 30%">%</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">EXTRA LIGHT</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->extra_light_porcent, 1) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">LIGHT</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->light_porcent, 1) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">LIGHT AMBAR</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->light_ambar_porcent, 1) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">AMBAR</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->ambar_porcent, 1) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">YELLOW</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->amarillas_porcent, 1) }}</td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>


    <section style="margin-top: 350px">
       <div class="row-2">

            <div class="col-2">
                <div class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>SIZE DISTRIBUTION</h4>
                    </div>

                    <img style="width: 100%" src="{{ $quickChartUrlCalibres }}">
                </div>
            </div>

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>SIZE DATA</h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 70%">NAME</th>
                                    <th style="width: 30%">%</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">+ 36</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->cal_mayor_36_porcent, 1) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">34 - 36</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->cal_34_36_porcent, 1) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">32 - 34</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->cal_32_34_porcent, 1) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">30 - 32</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->cal_30_32_porcent, 1) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">28 - 30</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->cal_28_30_porcent, 1) }}</td>
                                    </tr>
                                     <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">26 - 28</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->cal_26_28_porcent, 1) }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">< 26</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->cal_menor_26_porcent, 1) }}</td>
                                    </tr>
                                     <tr>
                                        <td style="font-size: 10px; padding: 5px 5px">Pre Caliber</td>
                                        <td style="font-size: 10px; padding: 5px 5px">{{ number_format($muestraFisrt->precalibre_porcent, 1) }}</td>
                                    </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>



    <section style="margin-top: 350px">
       <div class="row-1">

            <div class="col-1">
                <div class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>OBSERVATIONS</h4>
                    </div>

                    <p>
                        @if($muestraFisrt->observaciones != "") {!! $muestraFisrt->observaciones !!} @else NO OBSERVATION  @endif
                    </p>
                </div>
            </div>
        </div>
    </section>
    <br>




    <!--IMAGENES-->
    @if ($imagenesCount > 0)
        <section class="page_break">
            @foreach ($imagenes as $item)
                <div style="text-align: center;">
                    <div style="font-size: 13px; margin-bottom: 5px; margin-top:40px">
                        <b>{{ $item->descripcion }}</b>
                    </div>
                    <div style="display: block; text-align: center; width: 90%; margin:auto">
                        <img src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt=""
                            style="display: inline-block; width: 90%;">
                    </div>
                </div>
            @endforeach
        </section>
    @endif


  </body>




</html>
