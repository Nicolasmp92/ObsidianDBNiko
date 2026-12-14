<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PRE SIF CEREZAS</title>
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

            @page {
                margin-left: 0.5cm;
                margin-right: 0.2cm;
                margin-top: 0.8cm;
                margin-bottom: 0.5cm;
            }


            /*Tablas*/
            .table { border-collapse: collapse; margin: 0px 0; font-size: 1em; font-family: sans-serif; max-width: 100%;  box-shadow: 0 0 20px rgba(0, 0, 0, 0.15); }

            .table thead tr { background-color: white; color: black; text-align: middle; width: auto;}

            .table th, .table td { padding: 10px 5px; width: auto; overflow: auto;}

            .table tbody tr { border-bottom: 1px solid #dddddd; } .styled-table tbody tr:nth-of-type(even) { background-color: #f3f3f3; } .styled-table tbody tr:last-of-type { border-bottom: 2px solid #009879; }
     </style>

  </head>




  <body style="background-color: white" class="wrap2">

    <!--header-->
    <section>
        <div class="row-2">
            <div class="col-3">
                <img  style="width: 150px; height: 90px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>

            <div style="text-align: center" class="col-3">
                <div style="font-size: 20px"><b>INFORME DE RECEPCION DE LOTES</b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="font-size: 14px"><b>MONFRUT</b></div>
                    <div style="font-size: 14px"><b>CEREZAS</b></div>
                    <div style="margin-top: 5px; font-size:13px" class="text-1">Turno: @if($preSif->turno != "") <b>{{ $preSif->turno }}</b> @else <b>Sin info.</b> @endif </div>
                    <div style="margin-top: 5px; font-size:13px" class="text-1">Fecha Proceso:  <b>{{ $preSif->fecha_proceso->format('d-m-Y') }}</b></div>
                </div>
            </div>
        </div>
    </section>
    <br>
    <br>

    <!--Defectos Calidad y Condición-->
    <section style="margin-top: 50px">
        <div style="padding: 10px;" class="row-1">

            <div class="row-1">
                <table style="width: 100%"  class="table">
                    <thead style="font-size: 11px; color: black; text-align: center; color:black">
                        <tr style="border-bottom: 1px solid black">

                            <th class="border text-center text-white px-3">
                                <div>N° Orden</div>
                            </th>

                            <th>
                                <div>Especie</div>
                            </th>

                            <th>
                                <div>Variedad</div>
                            </th>

                            <th>
                                <div>Exportador</div>
                            </th>

                            <th>
                                <div>Productor</div>
                            </th>

                            <th>
                                <div>CSG</div>
                            </th>

                            <th>
                                <div>Lote</div>
                            </th>

                            <th>
                                <div>Estimado</div>
                                <div>Exportación (%)</div>
                            </th>

                            <th>
                                <div>Light (%)</div>
                            </th>

                            <th>
                                <div>Dark (%)</div>
                            </th>

                            <th>
                                <div>Dark Dark (%)</div>
                            </th>

                            <th>
                                <div>Prec. (%)</div>
                            </th>

                            <th>
                                <div>L (%)</div>
                            </th>

                            <th>
                                <div>XL (%)</div>
                            </th>

                            <th>
                                <div>J (%)</div>
                            </th>

                            <th>
                                <div>2J (%)</div>
                            </th>

                            <th>
                                <div>3J (%)</div>
                            </th>

                            <th>
                                <div>4J (%)</div>
                            </th>

                            <th>
                                <div>5J (%)</div>
                            </th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 11px; color: black; text-align: center;">

                        @foreach ($presifDetalle as $key)

                        @php
                            $rojoClaro    = $key->rojo_claro+$key->rojo;
                            $dark         = $key->rojo_caoba+$key->caoba;
                            $darkDark     = $key->regina+$key->caoba_oscuro;
                        @endphp

                            <tr class="text-center">

                                <td style="font-size: 11px">
                                    <div>{{ $key->proceso }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    Cerezas
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->variedad }}</div>
                                </td>


                                <td style="font-size: 11px">
                                    <div>{{ $key->exportador }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->productor }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->csg }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->lote }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div class="fs-6"><b>{{ number_format($key->exportable, 1) }}</b></div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ number_format($rojoClaro, 1) }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ number_format($dark, 1) }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ number_format($darkDark, 1) }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->precalibre }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->cal_l }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->cal_xl }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->cal_j }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->cal_2j }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->cal_3j }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->cal_4j }}</div>
                                </td>

                                <td style="font-size: 11px">
                                    <div>{{ $key->cal_5j }}</div>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

        </div>
    </section>







  </body>




</html>
