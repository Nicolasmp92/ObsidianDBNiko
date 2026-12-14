<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>INFORME RECEPCIÓN DE HIDROCOOLER</title>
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
                width: 200px;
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
                <img  style="width: 130px; height: 70px; margin-left:12px;" src="{{ asset('img/logo/logo.png') }}" alt="">
            </div>

            <div style="text-align: center; margin-top:10px" class="col-3">
                <div style="font-size: 12px"><b>REGISTRO CONTROL DE HIDROCOOLER </b></div>
            </div>

            <div class="col-3">
                <div style="text-align: right">
                    <div style="margin-top: 5px" class="text-1">CODIGO: <b>R-SGCB-39-5</b></div>
                    <div style="margin-top: 5px" class="text-1">VERSION: <b>3</b></div>
                    <div style="margin-top: 5px" class="text-1">FECHA:  <b>07-08-2024</b></div>
                    <div style="margin-top: 5px" class="text-1">DOCUMENTO:  <b>CONTROLADO</b></div>
                </div>
            </div>
        </div>
    </section>


    <!--INFORMACION-->
    <section style="margin-top: 90px">
        <div style="padding: 10px; border: 1px solid #666666; height: 70px;" class="row-2">

            <!--Información General-->
            <div class="col-6">
                <div style="padding:left:5px" class="text-1">
                    <div>
                        <div>FECHA: <span><b>{{ $hidrocooler->fecha->format('d-m-Y') }}</b></span></div>
                    </div>
                    <div style="margin-top: 10px">
                        <div>RESPONSABLE: <span><b>{{ $hidrocooler->responsable }}</b></span></div>
                    </div>
                </div>
            </div>

            <div class="col-6">
                <div style="padding:left:5px" class="text-1">
                    <div>
                        <div>FECHA REVISION: <span><b>{{ $hidrocooler->fecha_revision->format('d-m-Y') }}</b></span></div>
                    </div>

                    <div style="margin-top: 10px">
                        <div>NOMBRE Y FIRMA PCQI:</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <br>


    <!--REGISTROS HIDROCOOLER-->
    <section>
        <div class="row-2">
            <div class="col-1">
                <div style="padding-left:20px; padding-right:20px" class="text-1">
                    <div style="display: flex;" class="row-2">
                        <h3 style="font-size: 10px">REGISTROS CONTROL DE HIDROCOOLER</h3>
                    </div>

                    <div class="row-1">
                        <table style="width: 100%"  class="table">
                            <thead style="font-size: 11px; color: black; text-align: center; color:black">
                                <tr style="border-bottom: 1px solid black">
                                    <th style="font-size: 8px">EXPORTADORA</th>
                                    <th style="font-size: 8px">LOTE</th>
                                    <th style="font-size: 8px">ESPECIE</th>
                                    <th style="font-size: 8px">VARIEDAD</th>
                                    <th style="font-size: 8px">HR REC.</th>
                                    <th style="font-size: 8px">HR IN.</th>
                                    <th style="font-size: 8px">V. CADENA</th>
                                    <th style="font-size: 8px">TIEMPO (Min)</th>
                                    <th style="font-size: 8px">T° AGUA</th>
                                    <th style="font-size: 8px">T° P. ENT.</th>
                                    <th style="font-size: 8px">T° P. SAL. (A)</th>
                                    <th style="font-size: 8px">T° P. SAL. (M)</th>
                                    <th style="font-size: 8px">T° P. SAL. (B)</th>
                                    <th style="font-size: 8px">PPM</th>
                                    <th style="font-size: 8px">PH</th>
                                    <th style="font-size: 8px">MV</th>
                                    <th style="font-size: 8px">TURBIDEZ NTU</th>
                                    {{-- <th style="font-size: 8px">ACCION C.</th> --}}
                                </tr>
                            </thead>
                            <tbody style="font-size: 9px; color: black; text-align: center;">
                                @foreach ($muestras as $item)
                                    <tr>
                                        <td>{{ Str::limit($item->exportadora, 15) }}</td>
                                        <td>{{ $item->lote }}</td>
                                        <td>{{ $item->especie }}</td>
                                        <td>{{ $item->variedad }}</td>
                                        <td>{{ $item->hora_recepcion }}</td>
                                        <td>{{ $item->hora_inicio }}</td>
                                        <td>{{ $item->velocidad_cadena }}</td>
                                        <td>{{ $item->tiempo }}</td>
                                        <td>{{ $item->temp_agua }}</td>
                                        <td>{{ $item->temp_pulpa_entrada }}</td>
                                        <td>{{ $item->temp_pulpa_salida_alto }}</td>
                                        <td>{{ $item->temp_pulpa_salida_medio }}</td>
                                        <td>{{ $item->temp_pulpa_salida_bajo }}</td>
                                        <td>{{ $item->cloro_ppm }}</td>
                                        <td>{{ $item->cloro_ph }}</td>
                                        <td>{{ $item->cloro_mv }}</td>
                                        <td>{{ $item->turbidez_ntu }}</td>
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
    <br>
    <br>

     <!--INFORMACION-->
     @if ($muestrasCount > 0 && $muestrasCount <= 7)
        <section style="margin-top: 170px">
        @elseif($muestrasCount > 7 && $muestrasCount <= 10)
        <section style="margin-top: 220px">
        @elseif($muestrasCount > 10 && $muestrasCount <= 15)
        <section style="margin-top: 320px">
        @elseif($muestrasCount > 15)
        <section class="page_break">
     @endif

        <div class="row-2">

            <!--Información General-->
            <div class="col-6">
                <div style="padding:left:5px" class="text-1">
                    <div><b>OBSERVACIONES</b></div>
                    <br>
                    @if ($hidrocooler->observaciones != "")
                        <div style="font-size: 9px; margin-top:5px">{{ $hidrocooler->observaciones }}</div>
                    @endif
                    <div style="font-size: 9px; margin-top:5px">** REGISTRO T° PULPA SALIDA : ARRIBA (A)  - MEDIO (M) - BAJO (B)</div>
                    <div style="font-size: 9px; margin-top:5px">** Fungicida se aplica post lluvia bajo instrucción técnica.</div>
                    <div style="font-size: 9px; margin-top:5px">Planta: Embalajes y Frío Bonaterra S.A., Fundo santa Ana, Camino Camarico Las Virginias 1500, Rengo, del Libertador Gral. Bernardo O'higgins, Chile</div>




                </div>
            </div>

            <div class="col-6">
                <div class="row-1">
                    <table style="width: 100%"  class="table">
                        <thead style="font-size: 11px; color: black; text-align: center; color:black">
                            <tr style="border-bottom: 1px solid black">
                                <th style="font-size: 8px">CONSUMO</th>
                                <th style="font-size: 8px">PRODUCTO COMERCIAL</th>
                                <th style="font-size: 8px">DOSIS INICIAL</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 9px; color: black; text-align: center;">
                            <tr>
                                <td>CLORO (Kg)</td>
                                <td>{{ $hidrocooler->producto_cloro }}</td>
                                <td>{{ $hidrocooler->producto_cloro_gasto }}</td>
                            </tr>
                            <tr>
                                <td>ACIDO (Lt)</td>
                                <td>{{ $hidrocooler->producto_acido }}</td>
                                <td>{{ $hidrocooler->producto_acido_gasto }}</td>
                            </tr>
                            <tr>
                                <td>FUNGICIDA (Lt)</td>
                                <td>{{ $hidrocooler->producto_fungicida }}</td>
                                <td>{{ $hidrocooler->producto_fungicida_gasto }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br>

              <div style="font-size: 10px" class="base-dk">
                <div><b>CONTROL CLORO MANUAL</b></div>
                <div style="margin-top:5px">CLORO LIBRE PPM: <b>100-120</b></div>
                <div>RANGO PH: <b>6.5-7.5</b></div>
                <div>RANGO TURBIDEZ NTU: <b>20-50</b></div>
              </div>

              <div style="font-size: 10px" class="base-dk">
                <div><b>CONTROL CLORO ORP</b></div>
                <div style="margin-top:5px">RANGO MV: <b>750-1000</b></div>
                <div>RANGO PH: <b>6.5-7.5</b></div>
              </div>
            </div>
        </div>
    </section>
    <br>


  </body>




</html>
