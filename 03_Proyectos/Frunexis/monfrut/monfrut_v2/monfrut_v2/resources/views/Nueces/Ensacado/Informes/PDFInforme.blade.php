<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME PROCESOS DE {{ $procesos->Especie->nombre }}</title>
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
                <img  style="width: 120px; height: 70px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>

            <div style="text-align: center" class="col-3">
                <div style="font-size: 12px"><b>PROCESO ENSACADO DE NUECES</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="font-size: 14px"><b>{{ $procesos->Especie->nombre }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $procesos->Exportadora->nombre }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $procesos->Productor->razon_social }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $embalajeSelect->embalaje }}</b></div>
                    <div style="margin-top: 5px" class="text-1">Fecha Informe:  <b>{{ $fecha->format('d-m-Y') }}</b></div>
                </div>
            </div>
        </div>
    </section>




    <!--Nota e Información-->
    <section style="margin-top: 110px">
        <div style="padding: 10px; border: 1px solid #666666; height: 230px;" class="row-2">

            <!--Nota Inspección y % por Nota-->
            <div class="col-4">
                <div class="text-1">
                    <div style="font-size: 11px; text-align: center; margin-top:10px;"><b>NOTA INSPECCION</b></div>
                    <div style="margin-top:30px; display: flex; text-align: center;" class="row-2">
                            <span>
                                @if ($embalajeSelect->nota_muestra == 'A')
                                    <span style="font-size: 55px; color: #007000">{{ $embalajeSelect->nota_muestra }}</span>
                                @elseif ($embalajeSelect->nota_muestra == 'B')
                                    <span style="font-size: 55px; color: #f6d547">{{ $embalajeSelect->nota_muestra }}</span>
                                @elseif ($embalajeSelect->nota_muestra == 'C')
                                    <span style="font-size: 55px; color: #de5c1c">{{ $embalajeSelect->nota_muestra }}</span>
                                @endif
                            </span>
                    </div>
                    <br>
                    <div style="display: flex; text-align: center;" class="row-2">
                        <div><span style="font-size: 13px; color:black">{{ $embalajeSelect->embalaje }}</span></div>
                        <div><span style="font-size: 9px; color:#6c757d">EMBALAJE</span></div>
                    </div>
                </div>
            </div>

            <!--Información General-->
            <div class="col-3">
                <div style="font-size: 11px; padding:left:10px">INFORMACION GENERAL</div>
                <div style="border: 1px solid #f4f4f4; padding:left:10px;"></div>

                <div style="margin-top:20px; padding:left:10px" class="text-1">
                    <div>
                        <div>N° PROCESO:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->proceso }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>CODIGO:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->codigo }}{{ $procesos->id }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>PRODUCTOR:</div>
                        <div style="font-size: 10px"><b>{{ Str::limit($procesos->Productor->razon_social, 25) }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>CAMPO/PREDIO:</div>
                        <div style="font-size: 10px"><b>{{ Str::limit($procesos->campo, 25) }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>CSG:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->csg }}</b></div>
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
                        <div style="font-size: 10px"><b>{{ $procesos->Especie->nombre }}</b></div>
                    </div>
                    <div style="margin-top: 6px">
                        <div>VARIEDAD:</div>
                        <div style="font-size: 10px"><b>{{ $procesos->Variedad->nombre }}</b></div>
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


    <!--Puntos Críticos-->
    <section>
        <div class="row-2">

            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>PUNTOS CRITICOS</h4>
                    </div>
                </div>
            </div>
        </div>
        <br>


        <div style="margin-top: 30px; text-align: center" class="row-1">

           @foreach ($DefectsCriticalPoints as $defect=>$porcent)
            @if ($porcent == 0.0)
            @else
                <div class="col-4">
                    <div style="border: 1px solid black; border-radius:10px">
                        <div>
                            <div><h4 style="font-size: 10px">{{ Str::upper($defect) }}</h4></div>

                            @foreach ($nombreInglesDefectos as $defect_2=>$defectoIngles)
                                @if($defect_2 == $defect)
                                <div style="margin-top: 6px; font-size: 9px" class="text-1">{{ Str::upper($defectoIngles) }}</div>
                                @endif
                           @endforeach
                           <div style="font-size: 14px; margin-top: 6px; padding-bottom: 10px"><b>{{ number_format($porcent, 1) }}%</b></div>
                        </div>
                    </div>
                </div>
            @endif
           @endforeach

        </div>
    </section>
    <br>


    <!--Notas porcentajes calidad y condición-->
    <section style="margin-top:120px">
        <div class="row-2">

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>CALIFICACIONES EN MUESTRAS</h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 25%">Calificación</th>
                                    <th style="width: 25%">%</th>
                                    <th style="width: 50%"></th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">
                                <tr>
                                    <td style="font-size: 11px; color: #007000"><b>A</b></td>
                                    <td style="font-size: 9px">{{ number_format($PorACalidad, 1) }}</td>
                                    <td style="font-size: 9px">
                                        <img style="height: 13px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorACalidad)}}],backgroundColor:['rgba(0,112,0)']},],},}" width="80%">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 11px; color: #f6d547"><b>B</b></td>
                                    <td style="font-size: 9px">{{ number_format($PorBCalidad, 1) }}</td>
                                    <td style="font-size: 9px">
                                        <img style="height: 11px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorBCalidad)}}],backgroundColor:['rgba(246,213,71)']},],},}" width="80%">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 11px; color: #de5c1c"><b>C</b></td>
                                    <td style="font-size: 9px">{{ number_format($PorCCalidad, 1) }}</td>
                                    <td style="font-size: 9px">
                                        <img style="height: 11px" src="https://quickchart.io/chart?c={type:'progressBar',data:{datasets:[{data:[{{number_format($PorCCalidad)}}],backgroundColor:['rgba(222,92,28)']},],},}" width="80%">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4>DEFECTOS EN MUESTRA</h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="width: 70%">DEFECTO</th>
                                    <th style="width: 30%">%</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 11px; color: black; text-align: center;">

                                @foreach ($AllDefectos as $defect=>$porcent)
                                    @if ($porcent == 0.0)
                                    @else
                                        <tr>
                                            <td style="font-size: 9px">{{ Str::upper($defect) }}</td>
                                            <td style="font-size: 9px">{{ number_format($porcent, 1) }}</td>
                                        </tr>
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



    @if ($analisisSemillasCount > 0)
        <section class="page_break">

            <!--RENDIMIENTOS-->
            <section>
                <div class="row-2">

                    <div class="col-2">
                        <div class="text-1">
                            <div style="display: flex;" class="row-2">
                                <h4>GRAFICA RENDIMIENTO SEMILLA</h4>
                            </div>

                            <img style="width: 100%" src="{{ $quickChartUrlRendimientos }}">
                        </div>
                    </div>

                    <div class="col-2">
                        <div style="padding-left:20px; padding-right:20px" class="text-1">
                            <div style="display: flex;" class="row-2">
                                <h4>DATOS RENDIMIENTO SEMILLA</h4>
                            </div>

                            <div class="row-1">
                                <table style="width: 100%"  class="table">
                                    <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                        <tr style="border-bottom: 1px solid black">
                                            <th style="width: 70%">NOMBRE</th>
                                            <th style="width: 30%">%</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 11px; color: black; text-align: center;">

                                        @foreach ($resumenAnalisisSemilla as $item)

                                            @php
                                                if($item->sum_peso_muestra > 0){

                                                    $porcentRendimientoCascara   = $item->sum_peso_cascara*100/$item->sum_peso_muestra;
                                                    $porcentRendimientoSemilla   = $item->sum_peso_semilla*100/$item->sum_peso_muestra;
                                                    $porcentRendimientoMerma     = $item->sum_peso_merma*100/$item->sum_peso_muestra;

                                                } else {

                                                    $porcentRendimientoCascara   = 0;
                                                    $porcentRendimientoSemilla   = 0;
                                                    $porcentRendimientoMerma     = 0;
                                                }
                                            @endphp

                                            <tr>
                                                <td style="font-size: 10px; padding: 5px 5px">CASCARA</td>
                                                <td style="font-size: 10px; padding: 5px 5px">{{ number_format($porcentRendimientoCascara, 1) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 10px; padding: 5px 5px">SEMILLA</td>
                                                <td style="font-size: 10px; padding: 5px 5px">{{ number_format($porcentRendimientoSemilla, 1) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 10px; padding: 5px 5px">MERMA</td>
                                                <td style="font-size: 10px; padding: 5px 5px">{{ number_format($porcentRendimientoMerma, 1) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <br>


            <!--COLORES-->
            <section style="margin-top: 300px">
                <div class="row-2">

                    <div class="col-2">
                        <div class="text-1">
                            <div style="display: flex;" class="row-2">
                                <h4>GRAFICA COLORES SEMILLA</h4>
                            </div>

                            <img style="width: 100%" src="{{ $quickChartUrlColores }}">
                        </div>
                    </div>

                    <div class="col-2">
                        <div style="padding-left:20px; padding-right:20px" class="text-1">
                            <div style="display: flex;" class="row-2">
                                <h4>DATOS COLORES SEMILLA</h4>
                            </div>

                            <div class="row-1">
                                <table style="width: 100%"  class="table">
                                    <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                        <tr style="border-bottom: 1px solid black">
                                            <th style="width: 70%">NOMBRE</th>
                                            <th style="width: 30%">%</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 11px; color: black; text-align: center;">

                                        @foreach ($resumenAnalisisSemilla as $item)

                                            @php
                                                if($item->sum_peso_semilla > 0){

                                                    $porcentColoresExtraLight      = $item->sum_extra_light*100/$item->sum_peso_semilla;
                                                    $porcentColoresLight           = $item->sum_light*100/$item->sum_peso_semilla;
                                                    $porcentColoresLightAmbar      = $item->sum_light_ambar*100/$item->sum_peso_semilla;
                                                    $porcentColoresAmbar           = $item->sum_ambar*100/$item->sum_peso_semilla;
                                                    $porcentColoresAmarillas       = $item->sum_amarillas*100/$item->sum_peso_semilla;


                                                } else {

                                                    $porcentColoresExtraLight      = 0;
                                                    $porcentColoresLight           = 0;
                                                    $porcentColoresLightAmbar      = 0;
                                                    $porcentColoresAmbar           = 0;
                                                    $porcentColoresAmarillas       = 0;
                                                }
                                            @endphp

                                            <tr>
                                                <td style="font-size: 10px; padding: 5px 5px">EXTRA LIGHT</td>
                                                <td style="font-size: 10px; padding: 5px 5px">{{ number_format($porcentColoresExtraLight, 1) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 10px; padding: 5px 5px">LIGHT</td>
                                                <td style="font-size: 10px; padding: 5px 5px">{{ number_format($porcentColoresLight, 1) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 10px; padding: 5px 5px">LIGHT AMBAR</td>
                                                <td style="font-size: 10px; padding: 5px 5px">{{ number_format($porcentColoresLightAmbar, 1) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 10px; padding: 5px 5px">AMBAR</td>
                                                <td style="font-size: 10px; padding: 5px 5px">{{ number_format($porcentColoresAmbar, 1) }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 10px; padding: 5px 5px">AMARILLAS</td>
                                                <td style="font-size: 10px; padding: 5px 5px">{{ number_format($porcentColoresAmarillas, 1) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <br>


             <!--DEFECTOS SEMILLA-->
            <section style="margin-top: 260px">
                <div class="row-2">

                    <div class="col-1">
                        <div style="padding-left:20px; padding-right:20px" class="text-1">
                            <div style="display: flex;" class="row-2">
                                <h4>DEFECTOS SEMILLA</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <br>


                <div style="margin-top: 30px; text-align: center" class="row-1">

                @foreach ($DefectsCriticalPointsSemillas as $defect=>$porcent)
                    @if ($porcent == 0.0)
                    @else
                        <div class="col-4">
                            <div style="border: 1px solid black; border-radius:10px">
                                <div>
                                    <div><h4 style="font-size: 10px">{{ Str::upper($defect) }}</h4></div>

                                    @foreach ($nombreInglesDefectosSemillas as $defect_2=>$defectoIngles)
                                        @if($defect_2 == $defect)
                                        <div style="margin-top: 6px; font-size: 9px" class="text-1">{{ Str::upper($defectoIngles) }}</div>
                                        @endif
                                @endforeach
                                <div style="font-size: 14px; margin-top: 6px; padding-bottom: 10px"><b>{{ number_format($porcent, 1) }}%</b></div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach

                </div>
            </section>
            <br>

             <!--TOTAL DEFECTOS SEMILLAS-->
            <section style="margin-top:80px">
                <div class="row-2">

                    <div class="col-2">
                        <div style="padding-left:20px; padding-right:20px" class="text-1">
                            <div style="display: flex;" class="row-2">
                                <h4>TOTAL DEFECTOS SEMILLAS</h4>
                            </div>

                            <div class="row-1">
                                <table style="width: 100%"  class="table">
                                    <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                        <tr style="border-bottom: 1px solid black">
                                            <th style="width: 70%">DEFECTO</th>
                                            <th style="width: 30%">%</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 11px; color: black; text-align: center;">

                                        @foreach ($AllDefectosSemillas as $defect=>$porcent)
                                            @if ($porcent == 0.0)
                                            @else
                                                <tr>
                                                    <td style="font-size: 9px;padding:3px 3px">{{ Str::upper($defect) }}</td>
                                                    <td style="font-size: 9px;padding:3px 3px">{{ number_format($porcent, 1) }}</td>
                                                </tr>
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

        </section>
    @endif




     <!--IMAGENES-->
    @if ($imagenesCount > 0)
    <section class="page_break">
        <br>
        @foreach ($imagenes as $item)
            <div style="margin-top: 25px; text-align: center" class="base-dk">
                <div style="font-size: 10px; margin-bottom: 5px"><b>{{ $item->descripcion }}</b></div>
                <img style="width: 90%" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt="">
            </div>
        @endforeach
    </section>
    @endif




  </body>




</html>
