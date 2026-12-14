<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME CONTRAMUESTRA</title>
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

            .table th, .table td { padding: 4px 4px; width: auto; overflow: auto;}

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
                <div style="font-size: 14px"><b>INFORME DE PRE COSECHA</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="font-size: 14px"><b>{{ Str::upper($precosechas->especie) }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $precosechas->exportadora }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>{{ $precosechas->productor }}</b></div>
                    <div style="margin-top: 5px" class="text-1"><b>CSG: {{ $precosechas->csg }}</b></div>
                </div>
            </div>
        </div>
    </section>




    <!--DESCRIPCION-->
    <section style="margin-top: 100px">
        <div style="padding: 10px; border: 1px solid #666666; height: 120px;" class="row-2">
            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>FECHA INSPECCION: <span><b style="margin-left: 30px">{{ $precosechas->fecha->format('d-m-Y') }}</b></span></div>
                    <div style="margin-top: 8px">FECHA PRE COSECHA: <span><b style="margin-left: 18px">@if($precosechas->fecha_precosecha != "") {{ $precosechas->fecha_precosecha->format('d-m-Y') }} @else SIN INFO @endif</b></span></div>
                    <div style="margin-top: 8px">CSG: <span><b style="margin-left: 107px">{{ $precosechas->csg }}</b></span></div>
                    <div style="margin-top: 8px">CAMPO: <span><b style="margin-left: 93px">{{ Str::limit($precosechas->campo, '35') }}</b></span></div>
                    <div style="margin-top: 8px">VARIEDAD: <span><b style="margin-left: 77px">{{ $precosechas->variedad }}</b></span></div>

                </div>
            </div>

            <!--Información General-->
            <div class="col-2">
                <div style="padding:left:10px" class="text-1">
                    <div>TEMPORADA <span><b style="margin-left: 30px">{{ $precosechas->temporada }}</b></span></div>
                    <div style="margin-top:8px">N° MUESTRA: <span><b style="margin-left: 27px">{{ $muestraFisrt->numero }}</b></span></div>
                    <div style="margin-top:8px">ID MUESTRA: <span><b style="margin-left: 27px">{{ $muestraFisrt->nombre_muestra }}</b></span></div>
                </div>
            </div>


        </div>
    </section>
    <br>


    <!--GRAFICAS DE CALIBRES-->
    <section>
        <div class="row-2">

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>GRAFICA CALIBRES EN MUESTRA</b></h4>

                    </div>

                    <div class="row-1">
                        <img style="width: 100%" src="{{ $graficaCalibres }}" alt="">
                    </div>
                </div>
            </div>

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div class="row-1">
                        <div style="margin-top:10px">
                            <table style="width: 100%"  class="table">
                                <thead style="font-size: 9px; color: black; text-align: center; color:black">
                                    <tr style="border-bottom: 1px solid black">
                                        <th style="width: 30%">CALIBRE</th>
                                        <th style="width: 30%">%</th>
                                    </tr>
                                </thead>
                                <tbody style="font-size: 11px; color: black; text-align: center;">
                                    <tr>
                                        <td style="font-size: 10px;">PRECALIBRE</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->cal_precalibre_porcent, 1) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px;">XL</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->cal_xl_porcent, 1) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px;">J</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->cal_j_porcent, 1) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px;">2J</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->cal_2j_porcent, 1) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px;">3J</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->cal_3j_porcent, 1) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px;">4J</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->cal_4j_porcent, 1) }}</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>


    <!--GRAFICAS DE COLORES-->
    <section style="margin-top: 250px">
        <div class="row-2">

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>GRAFICA COLORES EN MUESTRA</b></h4>

                    </div>

                    <div class="row-1">
                        <img style="width: 100%" src="{{ $graficaColores }}" alt="">
                    </div>
                </div>
            </div>

            <div class="col-2">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div class="row-1">
                        <div style="margin-top:10px">
                            <table style="width: 100%"  class="table">
                                <thead style="font-size: 9px; color: black; text-align: center; color:black">
                                    <tr style="border-bottom: 1px solid black">
                                        <th style="width: 30%">COLOR</th>
                                        <th style="width: 30%">%</th>
                                    </tr>
                                </thead>
                                <tbody style="font-size: 11px; color: black; text-align: center;">
                                    <tr>
                                        <td style="font-size: 10px;">< 30%</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->color_menos_30_porcent, 1) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px;">30% - 50%</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->color_30_50_porcent, 1) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px;">50% - 70%</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->color_50_70_porcent, 1) }}</b></td>
                                    </tr>
                                    <tr>
                                        <td style="font-size: 10px;">> 70%</td>
                                        <td style="font-size: 11px;"><b>{{ number_format($muestraFisrt->color_mayor_70_porcent, 1) }}</b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>


     <!--RESUMEN MEDICIONES-->
     <section style="margin-top:250px">
        <div class="row-1">

            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>RESUMEN MEDICIONES</b></h4>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%;"  class="table">
                            <tbody style="font-size: 10px; color: black; text-align: center;">
                                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Cant.</th>
                                        <th>Mejilla (Avg)</th>
                                        <th>Brix (Avg)</th>
                                    </tr>
                                </thead>
                                @foreach ($medicionesResultados as $item)
                                    <tr style="text-align: center;">
                                        <td style="font-size: 10px"><b>{{ $item->tipo }}</b></td>
                                        <td style="font-size: 10px">{{ number_format($item->sum_id) }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->avg_mejilla_1, 1) }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->avg_brix, 1) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <!--MEDICIONES-->
    <section class="page_break">
        <div class="row-1">

            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h4><b>MUESTRAS MEDICIONES</b></h4>
                    </div>
                    @php $Num = 1; @endphp

                    <div class="row-1">
                        <table style="width: 100%;"  class="table">
                            <tbody style="font-size: 10px; color: black; text-align: center;">
                                <thead style="font-size: 10px; color: white; text-align: center; border-bottom: 1px solid #2c343b">
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Mejilla (Avg)</th>
                                        <th>Brix (Avg)</th>
                                        <th>Observaciones</th>
                                    </tr>
                                </thead>
                                @foreach ($mediciones as $item)

                                    <tr style="text-align: center;">
                                        <td style="font-size: 10px"><b>{{ $item->tipo }}</b></td>
                                        <td style="font-size: 10px">{{ number_format($item->mejilla_1, 1) }}</td>
                                        <td style="font-size: 10px">{{ number_format($item->brix, 1) }}</td>
                                        <td style="font-size: 10px"><b>{{ $item->observaciones }}</b></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!--IMAGENES-->
    @if ($imagenCount > 0)
        <section class="page_break">
            @foreach ($imagenes as $item)
            <div style="margin-top: 40px; text-align: center; margin-bottom: 25px" class="base-dk">
                    <div style="font-size: 11px; margin-bottom: 5px"><b>{{ $item->descripcion }}</b></div>
                    <img style="width: 90%" src="{{ $imgInspecciones }}{{ $item->imagenes }}" alt="">
                </div>
            @endforeach
        </section>
    @endif


  </body>


</html>
